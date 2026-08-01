import { ethers } from 'ethers';
import hre from 'hardhat';
import dotenv from 'dotenv';
import { resolve } from 'path';
import fs from 'fs';

dotenv.config({ path: resolve(process.cwd(), '../.env') });

async function main() {
    const RPC_URL = process.env.POLYGON_RPC_URL;
    const PRIVATE_KEY = process.env.POLYGON_PRIVATE_KEY;

    if (!RPC_URL || !PRIVATE_KEY) {
        throw new Error("Missing POLYGON_RPC_URL or POLYGON_PRIVATE_KEY in .env");
    }

    const provider = new ethers.JsonRpcProvider(RPC_URL);
    const wallet = new ethers.Wallet(PRIVATE_KEY, provider);

    console.log("Deploying CSPC Voting contract with the account:", wallet.address);

    const balanceRaw = await provider.getBalance(wallet.address);
    const balance = ethers.formatEther(balanceRaw);
    console.log("Wallet balance:", balance, "MATIC");

    if (balanceRaw === 0n) {
        console.error("Error: Wallet has no MATIC. Please fund the wallet before deploying.");
        process.exit(1);
    }

    // 1. Load Artifacts manually (Bypassing Hardhat Plugin Issues)
    const artifactPath = resolve(process.cwd(), './artifacts/contracts/Voting.sol/Voting.json');
    if (!fs.existsSync(artifactPath)) {
        throw new Error("Contract artifact not found. Run 'npx hardhat compile' first.");
    }
    const { abi, bytecode } = JSON.parse(fs.readFileSync(artifactPath, 'utf8'));

    // 2. Deploy
    const factory = new ethers.ContractFactory(abi, bytecode, wallet);
    const voting = await factory.deploy();

    console.log("Waiting for deployment...");
    await voting.waitForDeployment();

    const address = await voting.getAddress();
    console.log("Smart Contract deployed to:", address);

    console.log("Copy this address to your .env file:");
    console.log(`POLYGON_CONTRACT_ADDRESS=${address}`);
}

main()
    .then(() => process.exit(0))
    .catch((error) => {
        console.error(error);
        process.exit(1);
    });
