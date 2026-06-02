/**
 * Game play screen — question rendering, per-question timer, answer submission.
 * Consumes POST /api/games/{id}/submit per contracts/rest-api.md
 */

const PLAY = (() => {
    let gameId = null;
    let questions = [];
    let currentIndex = 0;
    let answers = [];
    let timerInterval = null;

    function init(id, qs) {
        gameId = id;
        questions = qs;
        answers = qs.map(q => ({ question_id: q.id, selected_index: null }));
        renderQuestion(0);
    }

    function renderQuestion(index) {
        currentIndex = index;
        const q = questions[index];
        const container = document.getElementById('play-question');
        if (!container) return;

        clearInterval(timerInterval);

        container.innerHTML = `
            <div class="question-number" aria-label="سؤال ${index + 1} من ${questions.length}">${index + 1} / ${questions.length}</div>
            <div class="question-text" id="question-text-${q.id}">${escapeHtml(q.text)}</div>
            <div class="options" id="options-${q.id}" role="group" aria-labelledby="question-text-${q.id}">
                ${q.options.map((opt, i) => `
                    <button class="option-btn" data-index="${i}" onclick="PLAY.selectAnswer(${i})" aria-label="الخيار ${i + 1}: ${escapeHtml(opt)}">
                        ${escapeHtml(opt)}
                    </button>`).join('')}
            </div>
            ${q.time_limit ? `<div class="timer" id="timer" role="timer" aria-label="الوقت المتبقي: ${q.time_limit} ثانية">⏱ ${q.time_limit}</div>` : ''}
        `;

        // Move keyboard focus to the container so screen readers announce the new question.
        container.setAttribute('tabindex', '-1');
        container.focus({ preventScroll: false });

        if (q.time_limit) {
            let remaining = q.time_limit;
            timerInterval = setInterval(() => {
                remaining--;
                const timerEl = document.getElementById('timer');
                if (timerEl) {
                    timerEl.textContent = `⏱ ${remaining}`;
                    timerEl.setAttribute('aria-label', `الوقت المتبقي: ${remaining} ثانية`);
                }
                if (remaining <= 0) {
                    clearInterval(timerInterval);
                    // Auto-advance: timed-out question counts as unanswered (FR-009a)
                    advance();
                }
            }, 1000);
        }
    }

    function selectAnswer(optionIndex) {
        answers[currentIndex].selected_index = optionIndex;
        // Highlight selected
        document.querySelectorAll('.option-btn').forEach((btn, i) => {
            btn.classList.toggle('selected', i === optionIndex);
        });
        // Auto-advance after short delay
        setTimeout(advance, 600);
    }

    function advance() {
        clearInterval(timerInterval);
        if (currentIndex + 1 < questions.length) {
            renderQuestion(currentIndex + 1);
        } else {
            submitAnswers();
        }
    }

    async function submitAnswers() {
        const container = document.getElementById('play-question');
        if (container) container.innerHTML = '<div class="loading">جارٍ احتساب نتيجتك...</div>';

        try {
            const { data } = await window.axios.post(`/api/games/${gameId}/submit`, { answers });
            showResults(data.data);
        } catch (err) {
            const msg = err.response?.data?.message || 'حدث خطأ، حاول مجدّداً.';
            if (container) container.innerHTML = `<div class="error">${escapeHtml(msg)}</div>`;
        }
    }

    function showResults(result) {
        const container = document.getElementById('play-question');
        if (!container) return;
        container.innerHTML = `
            <div class="results">
                <div class="score">${result.score} / ${result.total_questions}</div>
                <div class="points-earned">+${result.points_awarded} نقطة</div>
                ${result.is_first_completion
                    ? '<div class="badge">🎉 أول إكمال! نقاطك أُضيفت.</div>'
                    : '<div class="replay-note">تمرين — لا تضاف نقاط للإكمال المتكرر.</div>'}
                <div class="correct-answers">
                    ${result.correct_answers.map(ca =>
                        `<div class="answer-reveal" data-question="${ca.question_id}">
                            الإجابة الصحيحة: الخيار ${ca.correct_index + 1}
                         </div>`
                    ).join('')}
                </div>
                <a class="btn btn-primary" href="/">العودة للرئيسية</a>
            </div>
        `;
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    return { init, selectAnswer };
})();

window.PLAY = PLAY;
