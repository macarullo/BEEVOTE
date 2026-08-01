const hre = require("hardhat");
const crypto = require("crypto");

async function main() {
    console.log("=========================================");
    console.log("🚀 STARTING LOCAL POLYGON/WEB3 SIMULATION");
    console.log("=========================================\n");

    const [relayerWallet] = await hre.ethers.getSigners();
    console.log(`🔑 Server Wallet (Relayer) Address: ${relayerWallet.address}`);

    console.log("\n📦 Compiling and Deploying Smart Contract...");
    const Voting = await hre.ethers.getContractFactory("Voting");
    const votingContract = await Voting.deploy();
    await votingContract.waitForDeployment();
    const contractAddress = await votingContract.getAddress();
    console.log(`🏦 Contract officially deployed to simulated Polygon address: ${contractAddress}`);

    const NUM_VOTES = 50;
    console.log(`\n👨‍🎓 Simulating ${NUM_VOTES} students voting simultaneously (sending to Blockchain)...`);
    
    console.time("⏱️  Time to send 50 votes to the Blockchain (Writing)");
    for (let i = 0; i < NUM_VOTES; i++) {
        const fakeStudentHash = crypto.createHash('sha256').update(`student${i}@cspc.edu.ph`).digest('hex');
        const randomCandidate = Math.floor(Math.random() * 3) + 1;
        const currentTimestamp = Math.floor(Date.now() / 1000);

        const tx = await votingContract.relayVote(fakeStudentHash, randomCandidate, currentTimestamp);
        await tx.wait(); 
    }
    console.timeEnd("⏱️  Time to send 50 votes to the Blockchain (Writing)");

    console.log("\n📉 All votes are securely sealed on the Blockchain (On-Chain).");
    console.log(`Total votes recorded: ${await votingContract.getTotalVotes()}\n`);

    console.log("🔍 Testing Retrieval Speed: Fetching ALL votes from the Blockchain right now...");
    
    console.time("⏱️  Time to fetch ALL votes from the Blockchain (Reading)");
    const allVotes = await votingContract.getAllVotes();
    console.timeEnd("⏱️  Time to fetch ALL votes from the Blockchain (Reading)");

    console.log(`\n✅ Successfully retrieved ${allVotes.length} vote records from the smart contract!`);
    console.log("-----------------------------------------");
    console.log("Example of first 2 recorded votes (Hashes only):");
    console.log(`Vote 1: Voter Hash = ${allVotes[0].voterHash.slice(0, 15)}..., Candidate ID = ${allVotes[0].candidateId}`);
    console.log(`Vote 2: Voter Hash = ${allVotes[1].voterHash.slice(0, 15)}..., Candidate ID = ${allVotes[1].candidateId}`);
    console.log("-----------------------------------------\n");
    console.log("CONCLUSION: Reading data from the blockchain is completely FREE and virtually INSTANTANEOUS. Only writing data takes time and gas fees.");
}

main()
    .then(() => process.exit(0))
    .catch((error) => {
        console.error(error);
        process.exit(1);
    });
