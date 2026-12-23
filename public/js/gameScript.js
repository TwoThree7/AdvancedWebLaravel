const impossibleScores = [163, 166, 169, 172, 173, 175, 176, 178, 179];
const bogeyCheckouts = [159, 162, 163, 165, 166, 168, 169];
//there exists some values impossible to hit in a standard 3 dart visit 
//furthermore there are some values known as 'bogey' values, these are impossible to checkout
//using a double out approach


const $ = (selector, root = document) => root.querySelector(selector);
const gameModal = $('#game-modal');
const page = $('#game-page');
const matches = new WeakMap();
let currentCard = null;
let busy = false;

function el(tag, className, text) {
    const node = document.createElement(tag);
    node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
}

async function post(data) {
    const response = await fetch('/game/data', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': page.dataset.token, 'Accept': 'application/json' },
        body: new URLSearchParams(data)
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error('Request failed: ' + data.action);
    return result;
}

function showError(text) {
    $('#gm-error').textContent = text;
    $('#gm-error').classList.remove('hidden');
}
//preventing mutlople instances of the same request
async function run(task, errorText) {
    if (busy) return showError('Still saving, try again.');
    busy = true;
    try {
        await task();
    } catch (error) {
        console.error(error);
        showError(errorText);
    } finally {
        busy = false;
    }
}
//global vars - gathered from game inputs
const startScore = () => Number(currentCard.dataset.type);
const winLegs = () => Number(currentCard.dataset.legs);
const playerId = (side) => side === 0 ? currentCard.dataset.homeId : currentCard.dataset.awayId;
const playerName = (side) => side === 0 ? currentCard.dataset.homeName : currentCard.dataset.awayName;

// replay every visit to work out the current game match state

function getState() {
    const start = startScore();
    const remaining = [start, start];
    const legs = [0, 0];
    const legWinners = [];
    const history = [];
    let starter = 0;
    let turn = 0;

    matches.get(currentCard).visits.forEach(({ score }) => {
        const left = remaining[turn] - score;
        const bust = left < 0 || left === 1;
        history.push({ side: turn, score, bust, leg: legWinners.length + 1 });

        if (left === 0) {
            legs[turn]++;
            legWinners.push(turn);
            remaining.fill(start);
            starter = 1 - starter;
            turn = starter;
            return;
        }
        if (!bust) remaining[turn] = left;
        turn = 1 - turn;
    });

    return { remaining, legs, legWinners, turn, history, winner: legs.indexOf(winLegs()) };
}

function render() {
    const { remaining, legs, turn, winner, history } = getState();

    [0, 1].forEach((i) => {
        const panel = $('#gm-player-' + i);
        const thrown = history.filter((v) => v.side === i);
        const total = thrown.reduce((sum, v) => sum + (v.bust ? 0 : v.score), 0);
        const active = i === (winner === -1 ? turn : winner);

        ['border-blue-600', 'ring-2', 'ring-blue-600'].forEach((c) => panel.classList.toggle(c, active));
        $('.gm-name', panel).textContent = playerName(i);
        $('.gm-remaining', panel).textContent = remaining[i];
        $('.gm-legs', panel).textContent = 'Legs: ' + legs[i];
        $('.gm-avg', panel).textContent = (thrown.length ? total / thrown.length : 0).toFixed(2);
        $('.gm-prev', panel).textContent = thrown.length ? thrown[thrown.length - 1].score : '-';
    });

    $('#visits-empty').classList.toggle('hidden', history.length > 0);
    $('#visits-list').replaceChildren(...[...history].reverse().map((v) => {
        const item = el('li', 'flex justify-between py-1');
        item.append(
            el('span', 'text-neutral-500', 'Leg ' + v.leg + ', ' + playerName(v.side)),
            el('span', 'font-semibold', v.bust ? v.score + ' (bust)' : v.score)
        );
        return item;
    }));

    $('#game-modal-title').textContent = winner === -1
        ? startScore() + ', first to ' + winLegs()
        : playerName(winner) + ' wins!';
    $('#visit-form').classList.toggle('hidden', winner !== -1);
    $('#save-game-result').classList.toggle('hidden', winner === -1);
    $('#undo-visit').disabled = matches.get(currentCard).visits.length === 0;
    $('#gm-error').classList.add('hidden');
}

$('#setup-form').addEventListener('submit', (event) => {
    event.preventDefault();
    const opponent = $('#opponent').selectedOptions[0];
    const home = page.dataset.userName;
    const away = opponent.textContent.trim();
    const type = $('#mode-select').value;
    const legs = $('#leg-number').value;

    const card = el('button', 'match-card mb-3 w-full cursor-pointer rounded-2xl border border-neutral-300 px-4 py-3');
    card.type = 'button';
    Object.assign(card.dataset, {
        homeId: page.dataset.userId, homeName: home,
        awayId: opponent.value, awayName: away, type, legs
    });
    card.append(
        el('span', 'block font-semibold', home + ' v ' + away),
        el('span', 'block text-sm text-neutral-500', type + ', first to ' + legs)
    );
    matches.set(card, { visits: [], legIds: [] });

    $('#no-fixtures')?.remove();
    $('#player-card').append(card);
});

$('#player-card').addEventListener('click', (event) => {
    const card = event.target.closest('.match-card');
    if (!card || card.dataset.winnerId) return;

    currentCard = card;
    $('#gm-visit').value = '';
    render();
    gameModal.showModal();

    const match = matches.get(card);
    if (match.matchId === undefined) {
        run(async () => {
            const { matchId } = await post({
                action: 'start', awayId: playerId(1), type: startScore(), legsToWin: winLegs()
            });
            match.matchId = matchId;
        }, 'Could not start the match. Close and reopen it to retry.');
    }
});

$('#visit-form').addEventListener('submit', (event) => {
    event.preventDefault();
    const raw = $('#gm-visit').value.trim();
    const score = Number(raw);
    const { remaining, legWinners, turn, winner } = getState();

    if (winner !== -1) return;
    if (raw === '' || !Number.isInteger(score) || score < 0 || score > 180 || impossibleScores.includes(score)) {
        return showError('That score is not possible.');
    }
    if (score === remaining[turn] && (score > 170 || bogeyCheckouts.includes(score))) {
        return showError('That cannot be checked out on a double.');
    }

    run(async () => {
        const match = matches.get(currentCard);
        const { matchId, legIds, visits } = match;
        if (matchId === undefined) throw new Error('Match has not started yet.');

        const leg = legWinners.length;
        const left = remaining[turn] - score;
        if (legIds[leg] === undefined) {
            legIds[leg] = (await post({ action: 'leg_start', matchId, legNumber: leg + 1 })).legId;
        }

        const { visitId } = await post({
            action: 'visit', legId: legIds[leg], playerId: playerId(turn), score,
            dartsThrown: 3, dartsAtDouble: 0, isBust: left < 0 || left === 1 ? 1 : 0
        });

        visits.push({ score, visitId });
        $('#gm-visit').value = '';
        render();
    }, 'Could not save that score.');
});

$('#undo-visit').addEventListener('click', () => {
    const { visits } = matches.get(currentCard);
    if (visits.length === 0) return;

    run(async () => {
        await post({ action: 'undo', visitId: visits[visits.length - 1].visitId });
        visits.pop();
        render();
    }, 'Could not undo.');
});

$('#cancel-game').addEventListener('click', () => gameModal.close());

$('#save-game-result').addEventListener('click', () => {
    run(async () => {
        const card = currentCard;
        const { matchId, legIds } = matches.get(card);
        const { legWinners, winner } = getState();
        const winnerId = playerId(winner);
        const winnerName = playerName(winner);

        for (const [leg, side] of legWinners.entries()) {
            await post({ action: 'leg_end', legId: legIds[leg], winnerId: playerId(side) });
        }
        await post({ action: 'record', matchId });

        card.dataset.winnerId = winnerId;
        card.append(el('span', 'mt-2 block font-semibold text-green-700', 'Winner: ' + winnerName));
        gameModal.close();
    }, 'Could not save the result.');
});