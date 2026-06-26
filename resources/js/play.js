/**
 * Game play screen: question rendering, per-question timer, answer submission.
 * Consumes POST /api/games/{id}/submit per contracts/rest-api.md
 */

const PLAY = (() => {
    let gameId = null;
    let gameMeta = {};
    let questions = [];
    let currentIndex = 0;
    let answers = [];
    let timerInterval = null;
    let orderingTiles = [];
    let selectedTileIndex = null;
    let draggedTileIndex = null;

    function init(id, qs, meta = {}) {
        gameId = id;
        gameMeta = meta;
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
        container.classList.remove('play-area--ordering');

        if (isNumberOrderingGame() && canRenderOrderingRound(q)) {
            renderOrderingRound(q, index, container);
            return;
        }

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

        focusPlayArea(container);
        startTimer(q, remaining => `⏱ ${remaining}`);
    }

    function renderOrderingRound(q, index, container) {
        orderingTiles = extractNumbersFromText(q.text);
        selectedTileIndex = null;
        draggedTileIndex = null;

        container.classList.add('play-area--ordering');
        container.innerHTML = `
            <div class="ordering-shell">
                <div class="ordering-topline">
                    <span class="question-number" aria-label="جولة ${index + 1} من ${questions.length}">${index + 1} / ${questions.length}</span>
                    ${q.time_limit ? `<span class="ordering-timer" id="timer" role="timer" aria-label="الوقت المتبقي: ${q.time_limit} ثانية">${q.time_limit}</span>` : ''}
                </div>
                <div class="ordering-stage" aria-labelledby="ordering-title-${q.id}">
                    <div class="ordering-copy">
                        <p class="ordering-kicker">رتبها صح</p>
                        <h2 class="ordering-title" id="ordering-title-${q.id}">رتب الأرقام من الأصغر إلى الأكبر</h2>
                    </div>
                    <div class="ordering-rail" id="ordering-rail-${q.id}" role="list" aria-label="الأرقام الحالية">
                        ${renderOrderingTiles()}
                    </div>
                    <div class="ordering-actions">
                        <button class="btn btn-primary" type="button" onclick="PLAY.confirmOrdering()">تأكيد الترتيب</button>
                        <button class="btn btn-ghost" type="button" onclick="PLAY.shuffleOrdering()">خلط</button>
                    </div>
                </div>
            </div>
        `;

        focusPlayArea(container);
        startTimer(q, remaining => String(remaining));
    }

    function renderOrderingTiles() {
        return orderingTiles.map((num, i) => `
            <button
                class="ordering-tile${selectedTileIndex === i ? ' is-selected' : ''}"
                type="button"
                draggable="true"
                role="listitem"
                data-index="${i}"
                onclick="PLAY.pickOrderingTile(${i})"
                ondragstart="PLAY.dragOrderingTile(${i})"
                ondragover="event.preventDefault()"
                ondrop="PLAY.dropOrderingTile(${i})"
                aria-pressed="${selectedTileIndex === i ? 'true' : 'false'}"
                aria-label="الرقم ${escapeHtml(num)} في الموضع ${i + 1}">
                <span class="ordering-tile-index">${i + 1}</span>
                <strong>${escapeHtml(num)}</strong>
            </button>
        `).join('');
    }

    function rerenderOrderingRail() {
        const q = questions[currentIndex];
        const rail = document.getElementById(`ordering-rail-${q.id}`);
        if (rail) rail.innerHTML = renderOrderingTiles();
    }

    function pickOrderingTile(index) {
        if (selectedTileIndex === null) {
            selectedTileIndex = index;
            rerenderOrderingRail();
            return;
        }

        if (selectedTileIndex === index) {
            selectedTileIndex = null;
            rerenderOrderingRail();
            return;
        }

        swapOrderingTiles(selectedTileIndex, index);
        selectedTileIndex = null;
        rerenderOrderingRail();
    }

    function dragOrderingTile(index) {
        draggedTileIndex = index;
    }

    function dropOrderingTile(index) {
        if (draggedTileIndex === null || draggedTileIndex === index) return;

        moveOrderingTile(draggedTileIndex, index);
        draggedTileIndex = null;
        selectedTileIndex = null;
        rerenderOrderingRail();
    }

    function shuffleOrdering() {
        for (let i = orderingTiles.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            swapOrderingTiles(i, j);
        }

        selectedTileIndex = null;
        rerenderOrderingRail();
    }

    function confirmOrdering() {
        const q = questions[currentIndex];
        const optionIndex = matchingOptionIndex(orderingTiles, q.options);

        answers[currentIndex].selected_index = optionIndex >= 0 ? optionIndex : null;
        advance();
    }

    function selectAnswer(optionIndex) {
        answers[currentIndex].selected_index = optionIndex;

        document.querySelectorAll('.option-btn').forEach((btn, i) => {
            btn.classList.toggle('selected', i === optionIndex);
        });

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
            const msg = err.response?.data?.message || 'حدث خطأ، حاول مجددًا.';
            if (container) container.innerHTML = `<div class="error">${escapeHtml(msg)}</div>`;
        }
    }

    function showResults(result) {
        const container = document.getElementById('play-question');
        if (!container) return;

        container.classList.remove('play-area--ordering');

        if (isNumberOrderingGame()) {
            container.innerHTML = `
                <div class="results results--ordering">
                    <div class="score">${result.score} / ${result.total_questions}</div>
                    <div class="points-earned">+${result.points_awarded} نقطة</div>
                    ${result.is_first_completion
                        ? '<div class="badge">أول إكمال! نقاطك أُضيفت.</div>'
                        : '<div class="replay-note">تمرين - لا تضاف نقاط للإكمال المتكرر.</div>'}
                    <div class="ordering-result-note">
                        رتبت ${result.score} من ${result.total_questions} جولات بشكل صحيح.
                    </div>
                    <a class="btn btn-primary" href="/">العودة للرئيسية</a>
                </div>
            `;
            return;
        }

        container.innerHTML = `
            <div class="results">
                <div class="score">${result.score} / ${result.total_questions}</div>
                <div class="points-earned">+${result.points_awarded} نقطة</div>
                ${result.is_first_completion
                    ? '<div class="badge">أول إكمال! نقاطك أُضيفت.</div>'
                    : '<div class="replay-note">تمرين - لا تضاف نقاط للإكمال المتكرر.</div>'}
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

    function startTimer(q, formatter) {
        if (!q.time_limit) return;

        let remaining = q.time_limit;
        timerInterval = setInterval(() => {
            remaining--;
            const timerEl = document.getElementById('timer');

            if (timerEl) {
                timerEl.textContent = formatter(remaining);
                timerEl.setAttribute('aria-label', `الوقت المتبقي: ${remaining} ثانية`);
            }

            if (remaining <= 0) {
                clearInterval(timerInterval);
                advance();
            }
        }, 1000);
    }

    function focusPlayArea(container) {
        container.setAttribute('tabindex', '-1');
        container.focus({ preventScroll: false });
    }

    function isNumberOrderingGame() {
        const title = String(gameMeta.title || '');
        return title.includes('ترتيب') && title.includes('الأرقام');
    }

    function canRenderOrderingRound(q) {
        return extractNumbersFromText(q.text).length > 1;
    }

    function extractNumbersFromText(text) {
        return String(text).match(/\d+/g) || [];
    }

    function matchingOptionIndex(order, options) {
        const normalizedOrder = order.join(',');

        return options.findIndex(option => {
            const optionOrder = extractNumbersFromText(option).join(',');
            return optionOrder === normalizedOrder;
        });
    }

    function swapOrderingTiles(a, b) {
        [orderingTiles[a], orderingTiles[b]] = [orderingTiles[b], orderingTiles[a]];
    }

    function moveOrderingTile(from, to) {
        const [tile] = orderingTiles.splice(from, 1);
        orderingTiles.splice(to, 0, tile);
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    return {
        init,
        selectAnswer,
        pickOrderingTile,
        dragOrderingTile,
        dropOrderingTile,
        shuffleOrdering,
        confirmOrdering,
    };
})();

window.PLAY = PLAY;
