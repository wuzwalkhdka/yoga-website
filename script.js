// script.js - Yoga Studio Session Timer 🧘‍♀️

// ===== SESSION TIMER =====
let totalSeconds = 0;
let timerInterval = null;
let sessionName = '';

function startSession(name) {
    sessionName = name;
    totalSeconds = 0;

    // Clear any existing timer
    if (timerInterval) {
        clearInterval(timerInterval);
    }

    // Update display
    updateTimerDisplay();

    // Start counting
    timerInterval = setInterval(() => {
        totalSeconds++;
        updateTimerDisplay();
    }, 1000);

    alert('Starting ' + name + ' 🧘‍♀️ — Timer started!');
}

function stopSession() {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    if (totalSeconds === 0) {
        alert('No session was running.');
        return;
    }

    const mins = Math.floor(totalSeconds / 60);
    const secs = totalSeconds % 60;
    alert('Well done! Session completed 🧘‍♀️\n' + sessionName + ' — ' + mins + 'm ' + secs + 's');

    totalSeconds = 0;
    updateTimerDisplay();
}

function updateTimerDisplay() {
    const display = document.getElementById('timer-display');
    if (display) {
        const mins = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
        const secs = String(totalSeconds % 60).padStart(2, '0');
        display.textContent = mins + ':' + secs;
    }
}
