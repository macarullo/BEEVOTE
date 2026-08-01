# 🧪 BeeVote: System Testing Methodology

For your Title Defense, especially since you are developing a system for an academic requirement, panelists will ask how you proved the system works. Since you are building a Hybrid Web3 Application, your testing methodology must cover both **traditional software quality** and **blockchain integrity**.

It is highly recommended that you frame your testing around the **ISO/IEC 25010 Software Quality Standards**, as academic panels strongly prefer internationally recognized frameworks.

---

## 1. Functional Suitability Testing
*Proving that the system does what it is supposed to do.*

*   **End-to-End (E2E) Workflow Testing:** Simulating a user's entire journey. 
    *   *Test Case:* Student logs in via Google -> views candidates -> casts vote -> vote saves to MySQL -> vote is relayed to Polygon -> TxHash is returned.
*   **Smart Contract Validation:** Ensuring the Solidity contract deployed on the Polygon Amoy testnet correctly increments vote counts and rejects unauthorized transactions (only the Relayer should be able to write data).
*   **Role-Based Access Control (RBAC) Testing:** Using automated or manual tests to prove that a user with a `Voter` session cannot access `domain.com/admin` routes.

## 2. Security Testing (Crucial for Voting Systems)
*Proving the system is resistant to malicious attacks.*

*   **Immutability Verification:** Attempting to manually alter a vote record in the MySQL database (e.g., via phpMyAdmin) and demonstrating that the "Audit Dashboard" successfully detects the tampering because the local hash no longer matches the Polygon blockchain hash.
*   **Authentication Penetration:** Verifying that the `@my.cspc.edu.ph` domain restriction strictly rejects personal Gmail accounts (e.g., `@gmail.com`).
*   **Gasless Relayer Security:** Ensuring that the private key stored in the `.env` file is never exposed to the frontend browser (testing that no API endpoints leak the key).

## 3. Reliability & Fault Tolerance Testing
*Proving the system survives when things go wrong.*

*   **Network Disconnection Simulation:** Testing the system's behavior if the connection to the Alchemy RPC node fails. 
    *   *Expected Result:* The Laravel application should catch the exception, save the vote locally, and flag it as `pending_sync`, rather than crashing the voter's interface.
*   **Double-Voting Prevention:** Attempting to submit concurrent HTTP POST requests (via tools like Postman) using the same student session token to ensure the database strictly enforces uniqueness.

## 4. Performance Efficiency Testing
*Proving the system can handle the student population.*

*   **Concurrent Load Testing:** Using tools like **Apache JMeter** or **Artillery** to simulate 500+ users simultaneously hitting the login route and the vote submission route.
*   **Relayer Latency Audits:** Measuring the average time (in seconds) it takes for the Node.js Polygon relay script to generate and confirm a transaction hash during peak network hours.

## 5. Usability / User Acceptance Testing (UAT)
*Proving the system is understandable for normal users.*

*   **Sample Group Testing:** Conducting a UAT phase with a sample size of 30-50 actual students. 
*   **Metric:** Using surveys (like the System Usability Scale - SUS) to gather feedback on the "Glassmorphism" UI design and the clarity of the voting workflow.

---

### 💡 Recommendation for the Panel Presentation

In your thesis manuscript or presentation slides, create a matrix or a slide titled **"ISO/IEC 25010 Quality Evaluation"**. 

When a panelist asks, *"How do you know this system is reliable and secure?"* 

**Your Answer:** 
> *"We utilized the ISO/IEC 25010 framework to structure our testing. We conducted End-to-End functional testing to ensure the hybrid flow from Laravel to the Polygon Testnet works seamlessly. For Security, we simulated database tampering to prove our blockchain audit logs can detect anomalies. Finally, we performed User Acceptance Testing (UAT) with a sample group of students to validate the system's usability and responsiveness."*
