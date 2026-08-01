// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

/*
 * ============================================================================
 * SYSTEM LOGIC: CORE SMART CONTRACT (The Immutable Ledger)
 * ============================================================================
 * 
 * This contract is deployed on the Polygon blockchain network. 
 * It serves as the absolute, cryptographic final authority for all votes.
 * 
 * PANEL DEFENSE NOTES - WHY USE A SMART CONTRACT?
 * 1. Immutability: Once a vote is inserted into this contract, no one—not 
 *    even the university database admin or the original developer—can delete, 
 *    modify, or tamper with the record.
 * 2. Independent Auditability: Anyone with the contract address can view the 
 *    total votes on PolygonScan without needing access to our system backend.
 * ============================================================================
 */
contract Voting {
    // LOGIC: STRUCTURE DEFINITION
    // Defines exactly what pieces of data make up a single "Vote"
    struct Vote {
        string voterHash; // We use a one-way Hash of the student data to ensure privacy.
        uint256[] candidateIds; // The IDs of the chosen candidates.
        uint256 timestamp; // The exact second the vote occurred.
    }

    // LOGIC: THE PUBLIC LEDGER
    // This array stores every single vote in sequential order forever.
    Vote[] public votes;
    
    // Defines which Ethereum wallet is authorized as the system backend "relayer"
    address public relayer; 
    
    // Track identities that have already voted to prevent Double-Voting at the blockchain level.
    mapping(string => bool) public hasVoted;

    event VoteCast(string voterHash, uint256[] candidateIds, uint256 timestamp);

    // ============================================================================
    // LOGIC: CONTRACT DEPLOYMENT SETUP
    // Runs automatically and ONLY once when the contract is first published to the network.
    // It registers the creator (the system server) as the 'relayer'.
    // ============================================================================
    constructor() {
        relayer = msg.sender; 
    }

    // ============================================================================
    // LOGIC: ACCESS CONTROL SECURITY
    // This acts as a digital bouncer. It ensures that only the authorized server 
    // can write data to this contract. If a random hacker tries to inject fake votes,
    // this check will instantly reject the transaction.
    // ============================================================================
    modifier onlyRelayer() {
        require(msg.sender == relayer, "Only the Relayer server can cast votes");
        _;
    }

    // ============================================================================
    // LOGIC: THE CORE WRITE MECHANISM
    // This is the function the Javascript relayer calls to save a vote permanently.
    // It accepts the private hash, candidate choices, and time.
    // ============================================================================
    function relayVote(string memory _voterHash, uint256[] memory _candidateIds, uint256 _timestamp) public onlyRelayer {
        
        // SECURITY LOGIC: Blockchain-level Double Vote Prevention
        // Before accepting the transaction, verify this hash hasn't been saved before.
        require(!hasVoted[_voterHash], "This identity has already cast a vote on-chain");
        
        // LOGIC: Adding data to the blockchain array (Append-Only)
        votes.push(Vote({
            voterHash: _voterHash,
            candidateIds: _candidateIds,
            timestamp: _timestamp
        }));
        
        // Update our dictionary so they can never vote again.
        hasVoted[_voterHash] = true;
        
        // Emitting an event generates a searchable log entry on Polygonscan.
        emit VoteCast(_voterHash, _candidateIds, _timestamp);
    }

    // ============================================================================
    // LOGIC: READ FUNCTIONS
    // These functions allow the auditing dashboard to fetch the data.
    // Reading from the blockchain is completely free (requires no gas).
    // ============================================================================
    function getAllVotes() public view returns (Vote[] memory) {
        return votes;
    }

    // Fetch total number of votes
    function getTotalVotes() public view returns (uint256) {
        return votes.length;
    }
}
