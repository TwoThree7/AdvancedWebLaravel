const data = JSON.parse(document.getElementById('profile-data').textContent);
//datsa loaded from DB which i use to populate the stats tiles

const percent = (value, total) => total > 0 ? Math.min(100, Math.max(0, value / total * 100)) : 0;

function showCentre(title, value) {
    document.querySelector('.ring-center-title').textContent = title;
    document.getElementById('ring-center-value').textContent = value;
}

function renderRings() {
    const svg = document.getElementById('rings-svg');
    const rings = [
        { title: 'AVG', colour: '#ff3b30', value: percent(data.avg, 100), label: data.avg.toFixed(1) },
        { title: 'WIN', colour: '#34c759', value: percent(data.wins, data.totalMatches), label: data.wins },
        { title: 'DARTS', colour: '#007aff', value: percent(data.darts, data.totalDarts), label: data.darts }
    ];

    rings.forEach((ring, i) => {
        const radius = 101 - i * 23;
        const length = 2 * Math.PI * radius;
        const circle = (opacity) => {
            const node = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            const attributes = {
                cx: 110, cy: 110, r: radius, fill: 'none', stroke: ring.colour,
                'stroke-width': 18, 'stroke-opacity': opacity
            };
            Object.entries(attributes).forEach(([name, value]) => node.setAttribute(name, value));
            svg.appendChild(node);
            return node;
        };

        circle(0.15);
        if (ring.value === 0) return;

        const arc = circle(1);
        arc.setAttribute('stroke-linecap', 'round');
        
        arc.setAttribute('stroke-dasharray', length);
        arc.setAttribute('stroke-dashoffset', length * (1 - ring.value / 100));
        arc.setAttribute('transform', 'rotate(-90 110 110)');
        arc.addEventListener('mouseenter', () => showCentre(ring.title, ring.label));
        arc.addEventListener('mouseleave', () => showCentre('AVG', data.avg.toFixed(1)));
    });

    showCentre('AVG', data.avg.toFixed(1));
}

//From a UI/UX standpoint i found it better to have half the bars width represent the global user
//base's averge as average values can be misleading if many players score poorly 
function renderBars() {
    document.querySelectorAll('[data-bar]').forEach((bar) => {
        const { player, average } = data.scoring[bar.dataset.bar];
        bar.style.width = percent(player, average * 2) + '%';
    });
}

let currentPage = 0;
const pageSize = 5;

function renderMatches() {
    const rows = data.matches.slice(currentPage * pageSize, (currentPage + 1) * pageSize).map((match) => {
        const row = document.createElement('tr');
        row.setAttribute('class','my-table-row');
        [match.opponent, match.format, match.score, match.won ? 'Win' : 'Loss'].forEach((text) => {
            row.insertCell().textContent = text;
        });
        row.lastChild.className = match.won ? 'badge-win' : 'badge-loss';
        return row;
    });

    const body = document.getElementById('matches-body');
    body.replaceChildren(...rows);
    if (rows.length === 0) {
        const cell = body.insertRow().insertCell();
        cell.colSpan = 4;
        cell.textContent = 'No completed matches yet.';
    }

    document.getElementById('prev-page').disabled = currentPage === 0;
    document.getElementById('next-page').disabled = (currentPage + 1) * pageSize >= data.matches.length;
}

document.getElementById('prev-page').addEventListener('click', () => { currentPage--; renderMatches(); });
document.getElementById('next-page').addEventListener('click', () => { currentPage++; renderMatches(); });

document.getElementById('edit-btn').addEventListener('click', (event) => {
    document.querySelectorAll('.edit-field').forEach((field) => { field.disabled = false; });
    document.getElementById('save-btn').hidden = false;
    document.getElementById('avatar-picker').hidden = false;
    event.currentTarget.hidden = true;
});

//render all stat tiles 
renderRings();
renderBars();
renderMatches();