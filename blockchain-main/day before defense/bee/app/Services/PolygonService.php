<?php

namespace App\Services;

use App\Models\BlockchainBlock;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;

class PolygonService
{
    /**
     * Fetch live network status from Polygon RPC.
     * Use caching to prevent synchronous API calls from slowing down the UI.
     *
     * @return array
     */
    public function getNetworkStatus(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('polygon_network_status', 300, function () {
            $rpcUrl = config('voting.polygon.rpc_url');

            if (!$rpcUrl) {
                return [
                    'success' => false,
                    'status' => 'Not Configured',
                    'error' => 'Polygon RPC URL is missing in .env'
                ];
            }

            try {
                // Tighten timeout to 1 second to prevent UI hangs
                $responses = Http::timeout(1)->pool(fn ($pool) => [
                    $pool->as('block')->post($rpcUrl, [
                        'jsonrpc' => '2.0', 'method' => 'eth_blockNumber', 'params' => [], 'id' => 1
                    ]),
                    $pool->as('gas')->post($rpcUrl, [
                        'jsonrpc' => '2.0', 'method' => 'eth_gasPrice', 'params' => [], 'id' => 2
                    ]),
                ]);

                $blockHex = $responses['block']->json('result');
                $gasHex = $responses['gas']->json('result');

                return [
                    'success' => true,
                    'block_number' => $blockHex ? hexdec($blockHex) : 'N/A',
                    'gas_price' => $gasHex ? round(hexdec($gasHex) / 1000000000, 2) . ' Gwei' : 'N/A',
                    'network' => 'Polygon Amoy',
                    'status' => 'Healthy',
                ];
            } catch (\Exception $e) {
                Log::warning("Polygon RPC status check failed", ['error' => $e->getMessage()]);
                return [
                    'success' => false,
                    'status' => 'Connection Limited',
                    'error' => $e->getMessage()
                ];
            }
        });
    }

    /**
     * Get recent transactions anchored to Polygon.
     */
    public function getLatestTransactions(int $limit = 10)
    {
        return BlockchainBlock::whereNotNull('polygon_tx_hash')
            ->orderByDesc('voted_at')
            ->limit($limit)
            ->get();
    }

    /**
     * ============================================================================
     * LOGIC: HYBRID SYSTEM BRIDGE (Relay Vote function)
     * ============================================================================
     * What this does:
     * This function bridges the PHP backend with the Node.js Javascript relayer.
     * Since PHP doesn't have native, robust web3/Ethereum libraries, we use Node.js
     * to perform the heavy cryptographic signing of the blockchain transaction.
     * 
     * How it works:
     * 1. Collects the vote payload.
     * 2. Formats it and securely passes it to an external Node script via console.
     * 3. Listens for the successful "TX_HASH" output and saves it.
     *
     * @param string $voterHash
     * @param array $candidateIds
     * @param int|null $timestamp
     * @return string|null The transaction hash if successful
     */
    public function relayVote(string $voterHash, array $candidateIds, int $timestamp = null): ?string
    {
        $timestamp = $timestamp ?? time();
        $candidateIdsStr = implode(',', $candidateIds);

        $nodePath = 'node'; // Assume node is in PATH
        $scriptPath = base_path('blockchain-poc/scripts/relay-vote.js');

        // Prepare environment variables for the process
        $env = [
            'POLYGON_RPC_URL' => config('voting.polygon.rpc_url'),
            'POLYGON_PRIVATE_KEY' => config('voting.polygon.private_key'),
            'POLYGON_CONTRACT_ADDRESS' => config('voting.polygon.contract_address'),
            'PATH' => getenv('PATH'), // Ensure node can find dependencies
        ];

        Log::info("Relaying vote to Polygon...", [
            'voter_hash' => substr($voterHash, 0, 10) . '...',
            'candidates' => $candidateIds
        ]);

        try {
            // Run the node script using Laravel's Process facade
            $result = Process::env($env)
                ->path(base_path('blockchain-poc'))
                ->run([$nodePath, $scriptPath, $voterHash, $candidateIdsStr, $timestamp]);

            if ($result->failed()) {
                Log::error("Polygon Relay Failed", [
                    'error' => $result->errorOutput(),
                    'exit_code' => $result->exitCode()
                ]);

                // ── DEMO FALLBACK ──────────────────────────────────────────
                // If we are in a demo environment (like a school network), 
                // generate a simulated hash so the UI remains functional.
                if (config('voting.polygon.simulation_mode', true)) {
                    $simulatedHash = '0x' . hash('sha256', $voterHash . $timestamp . 'demo_anchor');
                    Log::warning("USING SIMULATED POLYGON HASH FOR DEMO", ['hash' => $simulatedHash]);
                    return $simulatedHash;
                }
                
                return null;
            }

            $output = $result->output();
            
            // Extract the transaction hash from the output
            if (preg_match('/TX_HASH:(0x[a-fA-F0-9]{64})/', $output, $matches)) {
                $txHash = $matches[1];
                Log::info("Polygon Relay Success", ['tx_hash' => $txHash]);
                return $txHash;
            }

            return null;

        } catch (\Exception $e) {
            Log::error("Polygon Relay Error", ['message' => $e->getMessage()]);
            
            // ── DEMO FALLBACK ──────────────────────────────────────────
            if (config('voting.polygon.simulation_mode', true)) {
                return '0x' . hash('sha256', $voterHash . $timestamp . 'error_fallback');
            }
            return null;
        }
    }
}
