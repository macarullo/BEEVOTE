const crypto = require('crypto');
const db = require('../config/db');

class BlockchainService {
    static GENESIS_PREV_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    static async addBlock(voterHash, candidateIds, electionId) {
        const timestamp = Math.floor(Date.now() / 1000);
        
        // 1. Get the chain tip
        const [lastBlocks] = await db.execute(
            'SELECT * FROM blockchain_blocks ORDER BY block_index DESC LIMIT 1'
        );
        const lastBlock = lastBlocks[0];

        const prevHash = lastBlock ? lastBlock.block_hash : this.GENESIS_PREV_HASH;
        const blockIndex = lastBlock ? lastBlock.block_index + 1 : 1;

        // 2. Compute vote hash
        const voteHash = this.computeVoteHash(voterHash, candidateIds, electionId, timestamp);

        // 3. Payload encryption (Simplified for Node.js - using AES-256-CBC)
        const payload = {
            voter_hash: voterHash,
            candidate_ids: candidateIds,
            election_id: electionId,
            voted_at: new Date().toISOString(),
            version: '1.0-node'
        };
        const payloadEncrypted = this.encrypt(JSON.stringify(payload));

        // 4. Compute block hash
        const blockHash = this.computeBlockHash(blockIndex, voteHash, prevHash, timestamp);

        // 5. Persist
        await db.execute(
            'INSERT INTO blockchain_blocks (block_index, vote_hash, prev_hash, block_hash, payload_encrypted, voted_at, nonce, election_id) VALUES (?, ?, ?, ?, ?, FROM_UNIXTIME(?), ?, ?)',
            [blockIndex, voteHash, prevHash, blockHash, payloadEncrypted, timestamp, 0, electionId]
        );

        return { blockIndex, voteHash, blockHash };
    }

    static computeVoteHash(voterHash, candidateIds, electionId, timestamp) {
        const secret = process.env.VOTER_SECRET;
        const sortedIds = [...candidateIds].sort((a, b) => a - b);
        const payloadString = sortedIds.join(',');
        const data = `${voterHash}|${payloadString}|${electionId}|${timestamp}|${secret}`;
        return crypto.createHash('sha256').update(data).digest('hex');
    }

    static computeBlockHash(blockIndex, voteHash, prevHash, timestamp) {
        const data = `${blockIndex}|${voteHash}|${prevHash}|${timestamp}`;
        return crypto.createHash('sha256').update(data).digest('hex');
    }

    // Basic encryption helper (Note: For real Laravel compatibility, more complex logic is needed)
    static encrypt(text) {
        const algorithm = 'aes-256-cbc';
        const key = crypto.scryptSync(process.env.SESSION_SECRET, 'salt', 32);
        const iv = crypto.randomBytes(16);
        const cipher = crypto.createCipheriv(algorithm, key, iv);
        let encrypted = cipher.update(text, 'utf8', 'hex');
        encrypted += cipher.final('hex');
        return iv.toString('hex') + ':' + encrypted;
    }

    static decrypt(text) {
        const algorithm = 'aes-256-cbc';
        const [ivHex, encryptedHex] = text.split(':');
        if (!ivHex || !encryptedHex) return null;
        
        const iv = Buffer.from(ivHex, 'hex');
        const key = crypto.scryptSync(process.env.SESSION_SECRET, 'salt', 32);
        const decipher = crypto.createDecipheriv(algorithm, key, iv);
        let decrypted = decipher.update(encryptedHex, 'hex', 'utf8');
        decrypted += decipher.final('utf8');
        return decrypted;
    }

    static async verifyChain() {
        const [blocks] = await db.execute('SELECT * FROM blockchain_blocks ORDER BY block_index ASC');
        let previousHash = this.GENESIS_PREV_HASH;
        
        for (const block of blocks) {
            if (block.prev_hash !== previousHash) {
                return { valid: false, message: `Chain broken at block #${block.block_index}`, tamperedAt: block.block_index };
            }
            
            const timestamp = Math.floor(new Date(block.voted_at).getTime() / 1000);
            const expectedHash = this.computeBlockHash(block.block_index, block.vote_hash, block.prev_hash, timestamp);
            
            if (block.block_hash !== expectedHash) {
                return { valid: false, message: `Block #${block.block_index} tampered`, tamperedAt: block.block_index };
            }
            
            previousHash = block.block_hash;
        }
        
        return { valid: true, message: `All ${blocks.length} blocks verified.` };
    }
}

module.exports = BlockchainService;
