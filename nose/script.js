const memo = document.querySelector('.memo');
const resetBtn = document.getElementById('reset');

const totalPairs = 16;
let cards = [];
let flipped = [];
let matched = [];

function shuffle(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}

function createBoard() {
    memo.innerHTML = '';
    cards = [];
    flipped = [];
    matched = [];
    let values = [];
    for (let i = 1; i <= totalPairs; i++) {
        values.push(i);
        values.push(i);
    }
    shuffle(values);
    values.forEach((val, idx) => {
        const btn = document.createElement('button');
        btn.className = 'card';
        btn.dataset.value = val;
        
        const img = document.createElement('img');
        img.src = `img${val}.png`;
        img.style.display = 'none';
        img.width = 36;
        img.height = 36;
        
        btn.appendChild(img);
        btn.addEventListener('click', () => flipCard(btn, idx));
        memo.appendChild(btn);
        cards.push(btn);
    });
}

function flipCard(btn, idx) {
    if (flipped.length < 2 && !flipped.includes(idx) && !matched.includes(idx)) {
        const img = btn.querySelector('img');
        img.style.display = 'block';
        
        flipped.push(idx);
        if (flipped.length === 2) {
            setTimeout(checkMatch, 700);
        }
    }
}

function checkMatch() {
    const [i1, i2] = flipped;
    if (cards[i1].dataset.value === cards[i2].dataset.value) {
        matched.push(i1, i2);
    } else {
        const img1 = cards[i1].querySelector('img');
        const img2 = cards[i2].querySelector('img');
        img1.style.display = 'none';
        img2.style.display = 'none';
    }
    flipped = [];
}

resetBtn.onclick = createBoard;
createBoard();

