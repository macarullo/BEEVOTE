import { ethers } from "ethers";
import dotenv from "dotenv";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Load env from root
dotenv.config({ path: path.resolve(__dirname, "../../.env") });

async function main() {
    const RPC_URL = process.env.POLYGON_RPC_URL;
    const PRIVATE_KEY = process.env.POLYGON_PRIVATE_KEY;

    if (!RPC_URL || !PRIVATE_KEY) {
        console.error("❌ Missing POLYGON_RPC_URL or POLYGON_PRIVATE_KEY in .env");
        process.exit(1);
    }

    console.log("🚀 Starting standalone deployment to Polygon Amoy...");
    
    const provider = new ethers.JsonRpcProvider(RPC_URL);
    const wallet = new ethers.Wallet(PRIVATE_KEY, provider);

    console.log(`👤 Deploying with account: ${wallet.address}`);
    
    const balance = await provider.getBalance(wallet.address);
    console.log(`💰 Account balance: ${ethers.formatEther(balance)} MATIC`);

    if (balance === 0n) {
        console.error("❌ Error: Insufficient funds for deployment.");
        process.exit(1);
    }

    // Load Artifact
    const artifactPath = path.resolve(__dirname, "../artifacts/contracts/Voting.sol/Voting.json");
    const artifact = JSON.parse(fs.readFileSync(artifactPath, "utf8"));

    const factory = new ethers.ContractFactory(artifact.abi, artifact.bytecode, wallet);

    console.log("⏳ Deploying contract...");
    const contract = await factory.deploy();

    console.log(`📡 Transaction hash: ${contract.deploymentTransaction().hash}`);
    
    await contract.waitForDeployment();
    
    const address = await contract.getAddress();
    console.log(`✅ Contract deployed to: ${address}`);
    console.log(`\n📌 Update your .env file with:\nPOLYGON_CONTRACT_ADDRESS=${address}`);
}

main().catch((error) => {
    console.error("❌ Deployment failed:", error);
    process.exit(1);
});
