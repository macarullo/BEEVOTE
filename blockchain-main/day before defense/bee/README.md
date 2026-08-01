# BeeVote 🐝

## Blockchain-based Voting and Tabulation System for Camarines Sur Polytechnic Colleges Organizations

BeeVote is a hybrid blockchain voting platform designed to provide secure, transparent, and immutable election results for institutional voting. It leverages the Laravel framework for a smooth user experience and the Polygon blockchain network for cryptographic proof of vote integrity.

## 🚀 System Overview

The system employs an **Off-Chain Data / On-Chain Proof** model. 
- **Off-Chain:** Student records, candidate profiles, and election configurations are stored in a secure MySQL database managed by Laravel.
- **On-Chain:** Each vote generates a cryptographic SHA-256 hash that is permanently anchored to the Polygon blockchain via a smart contract. This ensures that even if the database is compromised, the true results can be verified on-chain.

## 🛠️ Software Development Stack

The project utilizes a modern, robust technology stack specifically selected for security and scalability.

### Core Stack (Table 2)

| COMPONENT | TECHNOLOGY | VERSION |
|-----------|------------|---------|
| Operating System | Windows 11 | 25H2 |
| Web Server | Apache | 2.4 |
| Back-end | PHP (Laravel) | 8.2 (12.55) |
| Database | MySQL | 8.0 |
| Frontend | Tailwind CSS | 3.1.0 |
| Blockchain | Polygon | Amoy Testnet |
| Smart Contract | Solidity | 0.8.24 |
| Library | Ethers.js | 6.16.0 |

### Development Packages (Table 4)

| PACKAGE | VERSION | PURPOSE |
|---------|---------|---------|
| **Laravel** | 12.55 | Secure, modular, and scalable PHP framework. |
| **Socialite** | 5.25 | Secure Google OAuth 2.0 identity management. |
| **Vite** | 7.0.7 | Modern asset bundling and lightning-fast development. |
| **Eloquent**| 12.0 | Efficient Database ORM. |

## 🛡️ Key Features

- **Google OAuth Integration:** Restrict voting to valid university email domains (`@my.cspc.edu.ph`).
- **Blockchain Anchoring:** Every vote is signed and sent to the Polygon network for immutability.
- **Audit Dashboard:** Real-time verification of votes against the blockchain ledger.
- **Consensus Visualization:** Demonstrable multi-node decision processing (PBFT simulation).

## 📄 License

This project is developed for the Camarines Sur Polytechnic Colleges. All rights reserved.
