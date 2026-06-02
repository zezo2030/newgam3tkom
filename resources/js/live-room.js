const root = document.querySelector('.live-room-shell');

if (root) {
    const stateUrl = root.dataset.stateUrl;
    const startUrl = root.dataset.startUrl;
    const answerUrl = root.dataset.answerUrl;
    const statusEl = document.getElementById('live-status');
    const questionEl = document.getElementById('live-question');
    const participantsEl = document.getElementById('live-participants');
    const startBtn = document.getElementById('live-start');
    const copyBtn = document.getElementById('live-copy-link');
    let lastQuestionId = null;
    let busy = false;

    copyBtn?.addEventListener('click', async () => {
        await navigator.clipboard.writeText(window.location.href);
        copyBtn.textContent = 'تم النسخ';
        setTimeout(() => { copyBtn.textContent = 'نسخ الرابط'; }, 1400);
    });

    startBtn?.addEventListener('click', async () => {
        await window.axios.post(startUrl);
        await loadState();
    });

    async function loadState() {
        try {
            const { data } = await window.axios.get(stateUrl);
            render(data.data);
        } catch (error) {
            statusEl.textContent = error.response?.data?.message || 'تعذر تحديث الغرفة.';
        }
    }

    function render(state) {
        renderParticipants(state.participants);

        if (state.status === 'waiting') {
            statusEl.textContent = `في انتظار اللاعبين: ${state.participants.length} داخل الغرفة`;
            questionEl.innerHTML = '<p class="text-muted">اضغط بدء اللعب عندما يدخل صديقك.</p>';
            startBtn.hidden = false;
            lastQuestionId = null;
            return;
        }

        startBtn.hidden = true;

        if (state.status === 'finished') {
            statusEl.textContent = 'انتهت الجولة';
            questionEl.innerHTML = '<div class="results"><div class="score">النتيجة النهائية</div><p class="text-muted">راجع ترتيب اللاعبين في القائمة الجانبية.</p></div>';
            return;
        }

        statusEl.textContent = `سؤال ${state.current_question_index + 1} من ${state.total_questions}`;

        if (!state.question) {
            questionEl.innerHTML = '<p class="text-muted">لا يوجد سؤال حالي.</p>';
            return;
        }

        if (lastQuestionId !== state.question.id) {
            lastQuestionId = state.question.id;
            renderQuestion(state);
        } else {
            questionEl.querySelectorAll('.live-option').forEach((button) => {
                button.disabled = state.answered_current || busy;
            });
        }
    }

    function renderParticipants(participants) {
        participantsEl.innerHTML = participants.map((participant) => `
            <div class="live-player">
                <span>${escapeHtml(participant.name)}</span>
                <span class="live-player-score">${participant.score}</span>
            </div>
        `).join('');
    }

    function renderQuestion(state) {
        const q = state.question;
        questionEl.innerHTML = `
            <div class="live-question-number">${state.current_question_index + 1} / ${state.total_questions}</div>
            <div class="live-question-text">${escapeHtml(q.text)}</div>
            <div class="live-options">
                ${q.options.map((option, index) => `
                    <button class="live-option" type="button" data-index="${index}" ${state.answered_current ? 'disabled' : ''}>
                        ${escapeHtml(option)}
                    </button>
                `).join('')}
            </div>
        `;

        questionEl.querySelectorAll('.live-option').forEach((button) => {
            button.addEventListener('click', () => {
                questionEl.querySelectorAll('.live-option').forEach((opt) => {
                    opt.classList.remove('selected');
                });
                button.classList.add('selected');
                submitAnswer(q.id, Number(button.dataset.index));
            });
        });
    }

    async function submitAnswer(questionId, selectedIndex) {
        if (busy) return;
        busy = true;
        questionEl.querySelectorAll('.live-option').forEach((button) => {
            button.disabled = true;
        });

        try {
            const { data } = await window.axios.post(answerUrl, {
                question_id: questionId,
                selected_index: selectedIndex,
            });
            render(data.data);
        } catch (error) {
            statusEl.textContent = error.response?.data?.message || 'تعذر إرسال الإجابة.';
        } finally {
            busy = false;
        }
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    loadState();
    setInterval(loadState, 2000);
}
