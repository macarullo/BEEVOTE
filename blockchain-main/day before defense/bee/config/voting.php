<?php
return [
    'voter_secret' => env('VOTER_SECRET'),
    'email_domains' => explode(',', env('CSPC_EMAIL_DOMAINS', '@my.cspc.edu.ph')),
    'login_max_attempts' => env('LOGIN_MAX_ATTEMPTS', 5),
    'login_decay_minutes' => env('LOGIN_DECAY_MINUTES', 15),

    'consensus' => [
        'enabled' => env('BLOCKCHAIN_CONSENSUS_ENABLED', true),
        'mode' => env('BLOCKCHAIN_CONSENSUS_MODE', 'mock'), // 'mock' or 'network'
        'min_validators' => env('BLOCKCHAIN_MIN_VALIDATORS', 3),
        'required_approvals' => env('BLOCKCHAIN_REQUIRED_APPROVALS', 2),
        'nodes' => explode(',', env('BLOCKCHAIN_CONSENSUS_NODES', 'Validator-Node-A,Validator-Node-B,Validator-Node-C')),
    ],

    'polygon' => [
        'rpc_url' => env('POLYGON_RPC_URL'),
        'private_key' => env('POLYGON_PRIVATE_KEY'),
        'contract_address' => env('POLYGON_CONTRACT_ADDRESS'),
        'simulation_mode' => env('POLYGON_SIMULATION_MODE', true),
    ],
];