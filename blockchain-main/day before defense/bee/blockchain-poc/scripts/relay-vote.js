/*
 * ============================================================================
 * SYSTEM LOGIC: Polygon Blockchain Relayer
 * ============================================================================
 *
 * This script serves as the crucial bridge between the Laravel backend and the 
 * Polygon Blockchain. Since Laravel is written in PHP, and blockchain libraries 
 * (ethers.js/web3) are far more robust in Node.js, we invoke this script 
 * as a separate process to securely sign and broadcast the transaction.
 * 
 * PANEL DEFENSE NOTES - WHY DO WE NEED THIS?
 * 1. Gasless Voting: For usability, students must not be forced to buy crypto 
 *    or install wallets (like MetaMask) just to vote. This relayer acts on 
 *    their behalf, paying the network (gas) fees from a central server wallet.
 * 2. Security: The server's private key remains safely contained on the backend.
 *    It is never exposed to the frontend/browser.
 * ============================================================================
 */

import { ethers } from "ethers";
import fs from "fs";
import path from "path";
import { fileURLToPath } from 'url';
import dotenv from 'dotenv';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Load the Laravel environment variables so the script knows the server's private keys
dotenv.config({ path: path.resolve(__dirname, '../../.env') });

async function main() {
    // ============================================================================
    // LOGIC PHASE 1: Parse Input Parameters
    // We expect the Laravel server to provide the student's anonymized hash, 
    // their selected candidates, and the timestamp.
    // ============================================================================
    const voterHash = process.argv[2];
    const candidateIdsStr = process.argv[3];
    const timestamp = process.argv[4] || Math.floor(Date.now() / 1000);

    if (!voterHash || !candidateIdsStr) {
        console.error("Missing arguments. Usage: node relay-vote.js <voterHash> <candidateIds> <timestamp>");
        process.exit(1);
    }

    const candidateIds = candidateIdsStr.split(',').map(id => parseInt(id.trim()));

    // ============================================================================
    // LOGIC PHASE 2: Load Blockchain Credentials
    // The RPC_URL is the gateway to the blockchain (usually Infura or Alchemy).
    // The PRIVATE_KEY is the admin wallet that signs the transaction.
    // The CONTRACT_ADDRESS is where the Smart Contract is deployed.
    // ============================================================================
    const RPC_URL = process.env.POLYGON_RPC_URL;
    const PRIVATE_KEY = process.env.POLYGON_PRIVATE_KEY;
    const CONTRACT_ADDRESS = process.env.POLYGON_CONTRACT_ADDRESS;

    if (!RPC_URL || !PRIVATE_KEY || !CONTRACT_ADDRESS) {
        console.error("Missing environment variables: POLYGON_RPC_URL, POLYGON_PRIVATE_KEY, or POLYGON_CONTRACT_ADDRESS");
        process.exit(1);
    }

    try {
        // ============================================================================
        // LOGIC PHASE 3: Initialize the Cryptographic Tools
        // Provide the network gateway (Provider) and the signing key (Wallet).
        // ============================================================================
        const provider = new ethers.JsonRpcProvider(RPC_URL);
        const wallet = new ethers.Wallet(PRIVATE_KEY, provider);

        // ============================================================================
        // LOGIC PHASE 4: Load Smart Contract Specifications (ABI)
        // ABI (Application Binary Interface) tells Javascript what functions 
        // exist inside the Solidity Smart Contract so we can call them.
        // ============================================================================
        const artifactPath = path.resolve(__dirname, '../artifacts/contracts/Voting.sol/Voting.json');
        if (!fs.existsSync(artifactPath)) {
            console.error("Smart contract artifact not found. Did you run 'npx hardhat compile'?");
            process.exit(1);
        }
        const artifact = JSON.parse(fs.readFileSync(artifactPath, 'utf8'));
        const abi = artifact.abi;

        // ============================================================================
        // LOGIC PHASE 5: Bind the Contract Object
        // Connects the Address + the ABI + the Wallet.
        // ============================================================================
        const contract = new ethers.BaseContract(CONTRACT_ADDRESS, abi, wallet);

        // ============================================================================
        // LOGIC PHASE 6: EXECUTE TRANSACTION
        // This is the core action. We call `relayVote` on the blockchain.
        // The blockchain network will validate it, charge gas, and record it permanently.
        // ============================================================================
        console.log(`Relaying vote for ${voterHash.slice(0, 10)}... to Polygon`);

        const tx = await contract.relayVote(voterHash, candidateIds, timestamp);

        // We immediately return the Transaction Hash to Laravel.
        // This Hash acts as the permanent tracking number (like FedEx tracking).
        console.log(`TX_HASH:${tx.hash}`);

        // Wait for confirmation (optional, but good for logs)
        const receipt = await tx.wait();
        console.log(`Transaction confirmed in block ${receipt.blockNumber}`);

    } catch (error) {
        console.error("Blockchain Relay Failed:", error.message);
        process.exit(1);
    }
}

main();
