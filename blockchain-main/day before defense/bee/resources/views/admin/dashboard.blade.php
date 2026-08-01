@extends('layouts.dashboard', ['title' => 'Administrative Hub'])

@section('content')
<div class="bv-page" style="display: flex; flex-direction: column; gap: 28px;">
    
    <!-- PAGE HEADER -->
    <div style="background: rgba(11, 17, 32, 0.85); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 28px 36px; backdrop-filter: blur(16px); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);">
        <h1 style="font-size: 28px; font-weight: 900; color: #ffffff; margin: 0 0 6px 0; letter-spacing: -0.02em;">
            Infrastructure Overview
        </h1>
        <p style="font-size: 13px; font-weight: 500; color: #94a3b8; margin: 0;">
            Global system health, active voting pools, and node synchronization metrics.
        </p>
    </div>

    <!-- PRIMARY STATS GRID -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        
        <!-- Global Voters Card -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <span style="font-size: 12px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Global Voters</span>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(59, 130, 246, 0.12); color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div>
                <div style="font-size: 32px; font-weight: 900; color: #ffffff; line-height: 1.1; margin-bottom: 6px;">
                    {{ $totalVoters ?? 0 }}
                </div>
                <div style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; color: #22c55e; background: rgba(34, 197, 94, 0.1); padding: 4px 10px; border-radius: 20px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Verified Ledger
                </div>
            </div>
        </div>

        <!-- Active Pools Card -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <span style="font-size: 12px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Active Pools</span>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(16, 185, 129, 0.12); color: #22c55e; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-square-poll-vertical"></i>
                </div>
            </div>
            <div>
                <div style="font-size: 32px; font-weight: 900; color: #ffffff; line-height: 1.1; margin-bottom: 6px;">
                    {{ $activeElectionsCount ?? 0 }}
                </div>
                <div style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; color: #38bdf8; background: rgba(56, 189, 248, 0.1); padding: 4px 10px; border-radius: 20px;">
                    <i class="fa-solid fa-bolt" style="font-size: 9px;"></i> Operational
                </div>
            </div>
        </div>

        <!-- Node Health Card -->
        <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <span style="font-size: 12px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Node Health</span>
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(99, 102, 241, 0.12); color: #818cf8; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-database"></i>
                </div>
            </div>
            <div>
                <div style="font-size: 28px; font-weight: 900; color: #22c55e; line-height: 1.1; margin-bottom: 10px;">
                    Synced
                </div>
                <div style="width: 100%; height: 6px; background: rgba(255, 255, 255, 0.06); border-radius: 3px; overflow: hidden;">
                    <div style="height: 100%; width: 100%; background: #22c55e; border-radius: 3px; box-shadow: 0 0 10px rgba(34, 197, 94, 0.5);"></div>
                </div>
            </div>
        </div>

    </div>

    <!-- CONSENSUS NETWORK STATUS SECTION -->
    <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 28px; position: relative; overflow: hidden;">
        
        <!-- Section Title -->
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 24px; border-bottom: 1px solid rgba(255, 255, 255, 0.06); padding-bottom: 16px;">
            <div style="width: 4px; height: 16px; background: #FFB400; border-radius: 2px;"></div>
            <h2 style="color: #ffffff; font-size: 15px; font-weight: 900; letter-spacing: 0.05em; margin: 0; text-transform: uppercase;">
                Consensus Network Status
            </h2>
        </div>

        <!-- Background grid decoration -->
        <div style="position: absolute; inset: 0; opacity: 0.03; pointer-events: none; background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>

        <div style="display: flex; flex-direction: column; lg:flex-row; justify-content: space-between; align-items: center; gap: 32px; position: relative; z-index: 10;">
            
            <!-- Nodes Pipeline Area -->
            <div style="flex: 1; width: 100%; display: flex; justify-content: space-around; align-items: center; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.04); border-radius: 14px; padding: 30px 20px;">

                <!-- Node 1 -->
                <div style="display: flex; flex-direction: column; align-items: center;" id="node-1">
                    <div class="node-icon" style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center; font-size: 22px; transition: all 0.5s ease; color: #60a5fa;">
                        <i class="fa-solid fa-server"></i>
                    </div>
                    <span style="margin-top: 10px; font-weight: 800; font-size: 13px; color: #e2e8f0;">Node 1</span>
                    <span class="node-status" style="margin-top: 4px; font-size: 9px; font-weight: 800; letter-spacing: 0.05em; color: #64748b;">IDLE</span>
                </div>

                <!-- Connection Line 1 -->
                <div style="flex: 1; height: 2px; background: rgba(255, 255, 255, 0.08); margin: 0 16px; margin-bottom: 25px; position: relative; overflow: hidden; border-radius: 2px;">
                    <div class="link-1" style="height: 100%; background: #22c55e; width: 0%; transition: width 1.2s ease-in-out; box-shadow: 0 0 12px #22c55e;"></div>
                </div>

                <!-- Node 2 -->
                <div style="display: flex; flex-direction: column; align-items: center;" id="node-2">
                    <div class="node-icon" style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center; font-size: 22px; transition: all 0.5s ease; color: #60a5fa;">
                        <i class="fa-solid fa-server"></i>
                    </div>
                    <span style="margin-top: 10px; font-weight: 800; font-size: 13px; color: #e2e8f0;">Node 2</span>
                    <span class="node-status" style="margin-top: 4px; font-size: 9px; font-weight: 800; letter-spacing: 0.05em; color: #64748b;">IDLE</span>
                </div>

                <!-- Connection Line 2 -->
                <div style="flex: 1; height: 2px; background: rgba(255, 255, 255, 0.08); margin: 0 16px; margin-bottom: 25px; position: relative; overflow: hidden; border-radius: 2px;">
                    <div class="link-2" style="height: 100%; background: #22c55e; width: 0%; transition: width 1.2s ease-in-out; box-shadow: 0 0 12px #22c55e;"></div>
                </div>

                <!-- Node 3 -->
                <div style="display: flex; flex-direction: column; align-items: center;" id="node-3">
                    <div class="node-icon" style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center; font-size: 22px; transition: all 0.5s ease; color: #60a5fa;">
                        <i class="fa-solid fa-server"></i>
                    </div>
                    <span style="margin-top: 10px; font-weight: 800; font-size: 13px; color: #e2e8f0;">Node 3</span>
                    <span class="node-status" style="margin-top: 4px; font-size: 9px; font-weight: 800; letter-spacing: 0.05em; color: #64748b;">IDLE</span>
                </div>

            </div>

            <!-- Controls Panel -->
            <div style="width: 100%; max-width: 300px; background: rgba(11, 17, 32, 0.7); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 24px; text-align: center; backdrop-filter: blur(12px);">
                <div style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px;">Block Validation</div>
                
                <div id="consensus-result" style="font-size: 15px; font-weight: 800; color: #94a3b8; margin-bottom: 20px; height: 32px; display: flex; align-items: center; justify-content: center; letter-spacing: 0.03em;">
                    WAITING
                </div>

                <button onclick="triggerConsensusSimulation()" style="width: 100%; background: linear-gradient(135deg, #FFB400 0%, #e5a100 100%); color: #0b1120; font-weight: 900; font-size: 12px; letter-spacing: 0.08em; padding: 14px 20px; border-radius: 10px; border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(255, 180, 0, 0.3); transition: all 0.2s;">
                    <i class="fa-solid fa-microchip"></i> AUDIT BLOCK
                </button>

                <div style="margin-top: 16px; font-size: 10px; font-weight: 700; color: #22c55e; letter-spacing: 0.05em;">
                    <i class="fa-solid fa-shield-halved mr-1"></i> Public Polygon Network
                </div>
            </div>

        </div>
    </div>

    <!-- TRANSPARENCY FEED LOGS -->
    <div style="margin-top: 10px;">
        @include('partials.transparency-feed', ['title' => 'Global Infrastructure Log', 'logs' => $logs ?? []])
    </div>

</div>

<!-- CSS Animations para sa Node States -->
<style>
    @keyframes bvPulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(34, 197, 94, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    .node-active {
        background: rgba(34, 197, 94, 0.15) !important;
        border-color: #22c55e !important;
        color: #22c55e !important;
    }
    .node-success {
        background: rgba(34, 197, 94, 0.2) !important;
        border-color: #22c55e !important;
        color: #22c55e !important;
        box-shadow: 0 0 20px rgba(34, 197, 94, 0.4);
    }
    .pulse-animation {
        animation: bvPulse 1.5s infinite;
    }
</style>

<!-- Script para sa Simulation -->
<script>
    function triggerConsensusSimulation() {
        const nodes = [1, 2, 3];
        const elements = nodes.map(i => ({
            icon: document.querySelector(`#node-${i} .node-icon`),
            status: document.querySelector(`#node-${i} .node-status`)
        }));
        const links = [document.querySelector('.link-1'), document.querySelector('.link-2')];
        const resultBox = document.getElementById('consensus-result');

        // Reset
        elements.forEach(e => { 
            e.icon.className = 'node-icon';
            e.icon.style.cssText = 'width: 64px; height: 64px; border-radius: 50%; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center; font-size: 22px; transition: all 0.5s ease; color: #60a5fa;';
            e.status.textContent = 'IDLE'; 
            e.status.style.color = '#64748b'; 
        });
        links.forEach(l => { if (l) { l.style.transition = 'none'; l.style.width = '0%'; } });
        resultBox.innerHTML = 'WAITING'; 
        resultBox.style.color = '#94a3b8';

        setTimeout(() => {
            links.forEach(l => { if (l) l.style.transition = 'width 1.2s ease-in-out'; });

            // Node 1
            elements[0].icon.classList.add('node-active', 'pulse-animation');
            elements[0].status.textContent = 'VALIDATING...';
            elements[0].status.style.color = '#22c55e';

            setTimeout(() => {
                elements[0].icon.classList.remove('pulse-animation');
                elements[0].icon.classList.add('node-success');
                elements[0].status.textContent = 'VERIFIED';
                if (links[0]) links[0].style.width = '100%';

                // Node 2
                setTimeout(() => {
                    elements[1].icon.classList.add('node-active', 'pulse-animation');
                    elements[1].status.textContent = 'VALIDATING...';
                    elements[1].status.style.color = '#22c55e';

                    setTimeout(() => {
                        elements[1].icon.classList.remove('pulse-animation');
                        elements[1].icon.classList.add('node-success');
                        elements[1].status.textContent = 'VERIFIED';
                        if (links[1]) links[1].style.width = '100%';

                        // Node 3
                        setTimeout(() => {
                            elements[2].icon.classList.add('node-active', 'pulse-animation');
                            elements[2].status.textContent = 'ANCHORING...';
                            elements[2].status.style.color = '#22c55e';

                            setTimeout(() => {
                                elements[2].icon.classList.remove('pulse-animation');
                                elements[2].icon.classList.add('node-success');
                                elements[2].status.textContent = 'ANCHORED';
                                resultBox.innerHTML = '<i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> CONSENSUS (3/3)';
                                resultBox.style.color = '#22c55e';
                            }, 1500);
                        }, 1000);
                    }, 1500);
                }, 500);
            }, 1500);
        }, 100);
    }
</script>
@endsection