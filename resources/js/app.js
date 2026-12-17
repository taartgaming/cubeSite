import Alpine from 'alpinejs';
import {Alg} from "cubing/alg";
import {TwistyPlayer} from "cubing/twisty";
import {randomScrambleForEvent} from "cubing/scramble";
import {cube3x3x3} from "cubing/puzzles";
import {experimentalSolve3x3x3IgnoringCenters, setSearchDebug} from "cubing/search";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {

    const notationPlayer = document.getElementById('notation-player');
    const notationMoveLabel = document.getElementById('notation-current-move');

    document.querySelectorAll('[data-notation-move]').forEach((button) => {
        button.addEventListener('click', () => {
            const move = button.dataset.notationMove;
            if (!notationPlayer || !move) return;

            notationMoveLabel.innerText = move;
            notationPlayer.setAttribute('alg', move);
            requestAnimationFrame(() => {
                notationPlayer.jumpToStart?.();
                notationPlayer.play?.();
            });
        });
    });

    const form = document.getElementById('moveset-form');
    const input = document.getElementById('algorithm');
    const errorMessage = document.getElementById('error-message');

    if (form && input) {
        function isValidWCA(alg) {
            const regex = /^([UDFBRLMESxyz]w?['2]?)( [UDFBRLMESxyz]w?['2]?)*$/i;

            // Also handle empty strings if you want to allow them
            if (alg.trim() === "") return true;

            return regex.test(alg.trim());
        }

        form.addEventListener('submit', (event) => {
            if (!isValidWCA(input.value)) {
                event.preventDefault();
                input.classList.add('border-red-500');
                if (errorMessage) errorMessage.classList.remove('hidden');
            } else {
                input.classList.remove('border-red-500');
                if (errorMessage) errorMessage.classList.add('hidden');
            }
        });

        input.addEventListener('input', () => {
            input.classList.remove('border-red-500');
            if (errorMessage) errorMessage.classList.add('hidden');
        });
    }


    const scrambleDisplay = document.getElementById("scramble-display");
    const timerDisplay = document.getElementById("timer-display");
    const saveBtn = document.getElementById("save-btn");
    const retryScramble = document.getElementById("retry-scramble");

    if (scrambleDisplay && timerDisplay) {
        let currentScramble = "";
        let isLoadingScramble = false;
        let useFreshScrambleWorker = false;
        let startTime, timerInterval;
        let isRunning = false;
        let isSpacebarDown = false;
        let isPointerDown = false;
        let finalTimeMs = 0;
        let sessionTimes = [];
        let sessionSize = 1;
        let isPersonal = true;
        const scramblePlayer = document.getElementById('scramble-player');
        const historyList = document.getElementById('history-list');
        const timesList = document.getElementById('times-list');
        const playScramble = document.getElementById('play-scramble');
        const speedScramble = document.getElementById('speed-scramble');
        const solveStatus = document.getElementById('solve-status');
        const timerTouchControl = document.getElementById('timer-touch-control');
        const timerPanel = timerTouchControl?.parentElement;
        const solutionDisplay = document.getElementById('solution-display');
        const copySolution = document.getElementById('copy-solution');
        const playSolution = document.getElementById('play-solution');
        const cfopStages = document.getElementById('cfop-stages');
        let scrambleSpeed = 1;
        let currentSolution = "";

        document.querySelectorAll('[data-timer-dropdown]').forEach((dropdown) => {
            dropdown.open = window.matchMedia('(min-width: 1280px)').matches;
        });

        playScramble?.addEventListener('click', () => {
            if (!scramblePlayer) return;
            scramblePlayer.setAttribute('alg', currentScramble);
            scramblePlayer.setAttribute('experimental-setup-anchor', 'start');
            requestAnimationFrame(() => {
                if (typeof scramblePlayer.jumpToStart === 'function') {
                    scramblePlayer.jumpToStart();
                }
                if (typeof scramblePlayer.play === 'function') {
                    scramblePlayer.play();
                }
            });
        });

        speedScramble?.addEventListener('click', () => {
            scrambleSpeed = scrambleSpeed >= 4 ? 1 : scrambleSpeed * 2;
            speedScramble.innerText = `Speed: ${scrambleSpeed}x`;
            scramblePlayer?.setAttribute('tempo-scale', String(scrambleSpeed));
        });

        copySolution?.addEventListener('click', async () => {
            if (!currentSolution) return;
            await navigator.clipboard.writeText(currentSolution);
            copySolution.innerText = 'Copied';
            setTimeout(() => copySolution.innerText = 'Copy', 1000);
        });

        playSolution?.addEventListener('click', () => {
            if (!scramblePlayer || !currentSolution) return;
            scramblePlayer.setAttribute('experimental-setup-alg', currentScramble);
            scramblePlayer.setAttribute('experimental-setup-anchor', 'start');
            scramblePlayer.setAttribute('alg', currentSolution);
            requestAnimationFrame(() => {
                scramblePlayer.jumpToStart?.();
                scramblePlayer.play?.();
            });
        });

        async function calculateSolution() {
            if (!solutionDisplay) return;
            currentSolution = '';
            solutionDisplay.innerText = 'Calculating solution...';
            solveStatus && (solveStatus.innerText = 'Searching');
            try {
                const kpuzzle = await cube3x3x3.kpuzzle();
                const defaultPattern = kpuzzle.defaultPattern();
                const scrambledPattern = defaultPattern.applyAlg(currentScramble);
                let solution;

                try {
                    solution = (await experimentalSolve3x3x3IgnoringCenters(scrambledPattern)).toString();
                } catch (error) {
                    console.warn('Solver worker failed; using scramble inverse:', error);
                }

                if (!solution) solution = new Alg(currentScramble).invert().toString();

                const solvedPattern = scrambledPattern.applyAlg(solution);
                if (!solvedPattern.isIdentical(defaultPattern)) {
                    solution = new Alg(currentScramble).invert().toString();
                }

                currentSolution = solution;
                solutionDisplay.innerText = currentSolution;
                const moves = currentSolution.split(/\s+/).filter(Boolean);
                if (solveStatus) solveStatus.innerText = `${moves.length} moves · solved`;
                renderCfopStages(scrambledPattern, defaultPattern, moves);
            } catch (error) {
                console.error('Error calculating solution:', error);
                currentSolution = new Alg(currentScramble).invert().toString();
                solutionDisplay.innerText = currentSolution;
                if (solveStatus) solveStatus.innerText = 'Scramble inverse';
                renderCfopFallback(currentSolution);
            }
        }

        function hasSolvedOrbit(pattern, orbit, count) {
            const data = pattern.patternData[orbit];
            return data.pieces.slice(0, count).every((piece, index) => piece === index);
        }

        function renderCfopStages(startPattern, defaultPattern, moves) {
            if (!cfopStages) return;
            let state = startPattern;
            let crossEnd = null;
            let f2lEnd = null;
            let ollEnd = null;
            let pllEnd = null;

            moves.forEach((move, index) => {
                state = state.applyAlg(move);
                if (crossEnd === null && hasSolvedOrbit(state, 'EDGES', 8)) crossEnd = index + 1;
                if (f2lEnd === null && hasSolvedOrbit(state, 'EDGES', 12) && hasSolvedOrbit(state, 'CORNERS', 8)) f2lEnd = index + 1;
                if (ollEnd === null && f2lEnd !== null && isSolvedLastLayer(state)) ollEnd = index + 1;
                if (pllEnd === null && state.isIdentical(defaultPattern)) pllEnd = index + 1;
            });

            const boundaries = [crossEnd, f2lEnd, ollEnd, pllEnd].map((value) => value ?? moves.length);
            const names = ['Cross', 'F2L', 'OLL', 'PLL'];
            let previous = 0;
            cfopStages.innerHTML = names.map((name, index) => {
                const end = Math.max(previous, boundaries[index]);
                const segment = moves.slice(previous, end).join(' ');
                previous = end;
                return segment ? `<div class="border-b border-[#3A424C] py-3 last:border-b-0"><p class="mb-1 text-xs font-bold uppercase tracking-wider text-[#F4C430]">${name}</p><p class="break-words font-mono text-sm font-bold">${segment}</p></div>` : '';
            }).join('');
        }

        function isSolvedLastLayer(pattern) {
            const edges = pattern.patternData.EDGES.orientation;
            const corners = pattern.patternData.CORNERS.orientation;
            return edges.every((orientation) => orientation === 0) &&
                corners.every((orientation) => orientation === 0);
        }

        function renderCfopFallback(solution) {
            if (!cfopStages) return;
            const moves = solution.split(/\s+/).filter(Boolean);
            const partSize = Math.max(1, Math.ceil(moves.length / 4));
            const names = ['Cross', 'F2L', 'OLL', 'PLL'];
            cfopStages.innerHTML = names.map((name, index) => {
                const segment = moves.slice(index * partSize, index === 3 ? moves.length : (index + 1) * partSize).join(' ');
                return segment ? `<div class="border-b border-[#3A424C] py-3 last:border-b-0"><p class="mb-1 text-xs font-bold uppercase tracking-wider text-[#F4C430]">${name}</p><p class="break-words font-mono text-sm font-bold">${segment}</p></div>` : '';
            }).join('');
        }


        async function loadScramble() {
            if (isLoadingScramble) return;
            isLoadingScramble = true;
            currentScramble = "";
            retryScramble?.classList.add("hidden");
            scrambleDisplay.innerText = "Generating scramble...";

            let lastError;
            try {
                for (let attempt = 0; attempt < 3; attempt++) {
                    try {
                        const scrambleObj = await randomScrambleForEvent("333");
                        currentScramble = scrambleObj.toString();
                        scrambleDisplay.innerText = currentScramble;
                        if (scramblePlayer) scramblePlayer.setAttribute('alg', currentScramble);
                        calculateSolution();
                        return;
                    } catch (error) {
                        lastError = error;
                        if (!useFreshScrambleWorker) {
                            setSearchDebug({forceNewWorkerForEveryScramble: true});
                            useFreshScrambleWorker = true;
                        }
                        if (attempt < 2) {
                            scrambleDisplay.innerText = `Scramble failed; retrying (${attempt + 2}/3)...`;
                            await new Promise((resolve) => setTimeout(resolve, 300 * (attempt + 1)));
                        }
                    }
                }

                console.error("Error loading scramble after retries:", lastError);
                scrambleDisplay.innerText = "Couldn't load a scramble. Please try again.";
                retryScramble?.classList.remove("hidden");
            } finally {
                isLoadingScramble = false;
            }
        }

        retryScramble?.addEventListener("click", loadScramble);
        loadScramble();

        function updateDisplay(ms) {
            timerDisplay.innerText = (ms / 1000).toFixed(2);
        }

        function startTimer() {
            isRunning = true;
            startTime = Date.now();
            timerInterval = setInterval(() => {
                updateDisplay(Date.now() - startTime);
            }, 10);
        }

        function toggleTimerFromTap() {
            if (isRunning) {
                stopTimer();
            } else if (currentScramble && !isSpacebarDown && (!saveBtn || saveBtn.classList.contains('hidden'))) {
                startTimer();
            }
        }

        function isInteractiveTimerTarget(target) {
            return !(target instanceof Element) || Boolean(target.closest('button, a, input, select, textarea, summary, twisty-player, [contenteditable="true"]'));
        }

        function updateTimerReadyState() {
            const isReady = isSpacebarDown || isPointerDown;
            timerDisplay.classList.toggle("text-[#F4C430]", isReady);
            timerTouchControl?.classList.toggle('bg-[#F4C430]/10', isReady);
            timerTouchControl?.classList.toggle('ring-2', isReady);
            timerTouchControl?.classList.toggle('ring-[#F4C430]', isReady);
        }

        timerPanel?.addEventListener('pointerdown', (event) => {
            if (!isInteractiveTimerTarget(event.target)) {
                isPointerDown = true;
                updateTimerReadyState();
            }
        });

        function clearPointerReadyState() {
            if (!isPointerDown) return;
            isPointerDown = false;
            updateTimerReadyState();
        }

        window.addEventListener('pointerup', clearPointerReadyState);
        window.addEventListener('pointercancel', clearPointerReadyState);
        window.addEventListener('blur', clearPointerReadyState);

        timerPanel?.addEventListener('click', (event) => {
            if (isInteractiveTimerTarget(event.target)) return;

            toggleTimerFromTap();
        });

        timerTouchControl?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.repeat) {
                event.preventDefault();
                toggleTimerFromTap();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.code === "Space") {
                if (isInteractiveTimerTarget(e.target)) return;

                e.preventDefault();

                if (isRunning) {
                    stopTimer();
                } else if (currentScramble && !isSpacebarDown && (!saveBtn || saveBtn.classList.contains('hidden'))) {
                    isSpacebarDown = true;
                    updateTimerReadyState();

                    updateDisplay(0);
                }
            } else if (isRunning) {
                stopTimer();
            }
        });

        document.addEventListener("keyup", (e) => {
            if (e.code === "Space" && isSpacebarDown && !isRunning) {
                isSpacebarDown = false;
                updateTimerReadyState();

                startTimer();
            }
        });


        const saveStatus = document.getElementById("save-status");
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const plusTwoBtn = document.getElementById("plus-two-btn");
        const dnfBtn = document.getElementById("dnf-btn");
        const copyScramble = document.getElementById("copy-scramble");
        const personalToggle = document.getElementById("personal-toggle");
        const personalPanel = document.getElementById("personal-panel");
        const clearSession = document.getElementById("clear-session");

        function formatTime(ms) {
            return ms === null ? '-' : (ms / 1000).toFixed(2) + 's';
        }

        function sessionAverage(times) {
            if (times.length < 3) return null;
            const valid = times.filter((time) => time !== null);
            if (valid.length < 3) return null;
            if (sessionSize === 1) return valid.reduce((sum, time) => sum + time, 0) / valid.length;
            const ordered = [...valid].sort((a, b) => a - b);
            if (sessionSize === 5) {
                return (ordered.slice(1, 4).reduce((sum, time) => sum + time, 0) / 3);
            }
            return (ordered[0] + ordered[1]) / 2;
        }

        function refreshSession() {
            document.getElementById("session-count").innerText = sessionTimes.length;
            const mean = sessionTimes.length
                ? sessionTimes.reduce((sum, time) => sum + (time ?? 0), 0) / sessionTimes.length
                : null;
            const valid = sessionTimes.filter((time) => time !== null);
            document.getElementById("session-mean").innerText = formatTime(mean);
            document.getElementById("session-best").innerText = valid.length ? formatTime(Math.min(...valid)) : '-';
            document.getElementById("session-average").innerText = formatTime(sessionAverage(sessionTimes));
            if (timesList) {
                timesList.innerHTML = sessionTimes.map((time, index) => {
                    const timeColor = time === null ? 'border-[#D62839] text-[#D62839]' : 'border-[#F4C430] text-[#F4C430]';
                    return `<span class="min-w-[5rem] rounded-md border-2 ${timeColor} bg-[#20262D] px-3 py-2 text-center font-mono text-sm font-bold shadow-[2px_2px_0_#2874D0]">${index + 1}. ${time === null ? 'DNF' : formatTime(time)}</span>`;
                }).join('');
            }
            if (historyList) {
                historyList.innerHTML = sessionTimes.length
                    ? [...sessionTimes].reverse().map((time, index) =>
                        `<div class="flex justify-between rounded border border-[#3A424C] px-3 py-2 text-sm"><span class="text-[#AEB6C1]">Solve ${sessionTimes.length - index}</span><span class="font-mono font-bold">${time === null ? 'DNF' : formatTime(time)}</span></div>`
                    ).join('')
                    : '<p class="py-4 text-center text-sm text-[#AEB6C1]">No session times yet.</p>';
            }
        }

        document.querySelectorAll(".session-size").forEach((button) => {
            button.addEventListener("click", () => {
                sessionSize = Number(button.dataset.sessionSize);
                document.querySelectorAll(".session-size").forEach((item) => item.classList.remove("border-[#F4C430]", "bg-[#2874D0]"));
                button.classList.add("border-[#F4C430]", "bg-[#2874D0]");
                refreshSession();
            });
        });
        document.querySelector('[data-session-size="1"]')?.classList.add("border-[#F4C430]", "bg-[#2874D0]");

        personalToggle?.addEventListener("change", () => {
            isPersonal = personalToggle.checked;
            personalPanel?.classList.toggle("hidden", !isPersonal);
        });

        copyScramble?.addEventListener("click", async () => {
            await navigator.clipboard.writeText(currentScramble);
            copyScramble.innerText = "Copied";
            setTimeout(() => copyScramble.innerText = "Copy", 1000);
        });

        clearSession?.addEventListener("click", () => {
            sessionTimes = [];
            refreshSession();
        });

        function showPenaltyControls(show) {
            [saveBtn, plusTwoBtn, dnfBtn].forEach((button) => {
                if (button) button.classList.toggle("hidden", !show);
            });
        }

        function stopTimer() {
            clearInterval(timerInterval);
            isRunning = false;
            finalTimeMs = Date.now() - startTime;
            updateDisplay(finalTimeMs);
            showPenaltyControls(true);
        }

        if (saveBtn) {
            saveBtn.addEventListener("click", async () => {
                showPenaltyControls(false);
                saveBtn.disabled = true;

                try {
                    const response = await fetch('/solves', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            scramble: currentScramble,
                            time_ms: finalTimeMs
                        })
                    });

                    if (response.ok) {
                        const result = await response.json();
                        if (result.earned_medals?.length) {
                            const medalLabels = {
                                'first-solve': 'First Solve',
                                'ten-solves': '10 Solves',
                                'fifty-solves': '50 Solves',
                                'sub-60': 'Sub-60',
                                'sub-30': 'Sub-30',
                                'sub-20': 'Sub-20',
                                'sub-15': 'Sub-15',
                                'personal-best': 'Personal Best',
                            };
                            result.earned_medals.forEach((slug) => {
                                const medal = document.querySelector(`#timer-medals [data-medal-slug="${slug}"]`);
                                if (medal) {
                                    medal.className = 'aspect-square rounded-full border-2 border-[#F4C430] bg-[#EF8B2C] text-[#101214] flex items-center justify-center text-xs font-black';
                                }
                            });
                            if (saveStatus) {
                                saveStatus.innerText = `Medal earned: ${medalLabels[result.earned_medals[0]]}`;
                                saveStatus.classList.remove('hidden');
                            }
                        }
                        sessionTimes.push(finalTimeMs);
                        refreshSession();
                        if (saveStatus) {
                            saveStatus.innerText = result.earned_medals?.length
                                ? `Medal earned: ${medalLabels[result.earned_medals[0]]}`
                                : "Solve saved!";
                            saveStatus.classList.remove('hidden');
                            setTimeout(() => {
                                saveStatus.classList.add('hidden');
                            }, 2000);
                        }
                        updateDisplay(0);
                        loadScramble();
                    } else {
                        console.error("Server error", await response.text());
                        alert("Error saving solve. Are you logged in?");
                        showPenaltyControls(true);
                    }
                } catch (error) {
                    console.error("Fetch Error:", error);
                    alert("Something went wrong.");
                    showPenaltyControls(true);
                }
                saveBtn.disabled = false;
            });
        }

        plusTwoBtn?.addEventListener("click", () => {
            finalTimeMs += 2000;
            updateDisplay(finalTimeMs);
            if (saveBtn) saveBtn.click();
        });

        dnfBtn?.addEventListener("click", () => {
            sessionTimes.push(null);
            refreshSession();
            showPenaltyControls(false);
            updateDisplay(0);
            loadScramble();
        });

        refreshSession();
    }
    const player = document.getElementById('player');
    const playButton = document.getElementById('play-btn');

    if (player && playButton) {
        playButton.addEventListener('click', () => {
            player.play();
        });
    }
});
