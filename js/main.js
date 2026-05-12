// ============================================================
// Энциклопедия космоса — JavaScript
// ============================================================

// === Анимация звёздного неба ===
(function () {
    const canvas = document.getElementById('stars-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let stars = [];
    let animationId;

    function resize() {
        canvas.width  = window.innerWidth;
        canvas.height = window.innerHeight;
        createStars();
    }

    function createStars() {
        stars = [];
        const count = Math.floor((canvas.width * canvas.height) / 4000);
        for (let i = 0; i < count; i++) {
            stars.push({
                x:       Math.random() * canvas.width,
                y:       Math.random() * canvas.height,
                radius:  Math.random() * 1.4 + 0.2,
                alpha:   Math.random(),
                speed:   Math.random() * 0.005 + 0.002,
                phase:   Math.random() * Math.PI * 2,
            });
        }
    }

    function draw(timestamp) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        stars.forEach(s => {
            s.alpha = 0.3 + 0.7 * Math.abs(Math.sin(timestamp * s.speed + s.phase));
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.radius, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255,255,255,${s.alpha})`;
            ctx.fill();
        });
        animationId = requestAnimationFrame(draw);
    }

    window.addEventListener('resize', resize);
    resize();
    animationId = requestAnimationFrame(draw);
})();

// === Мобильное меню ===
(function () {
    const burger = document.getElementById('burger');
    if (!burger) return;
    let menu = document.querySelector('.mobile-menu');

    if (!menu) {
        menu = document.createElement('div');
        menu.className = 'mobile-menu';
        const nav = document.querySelector('.main-nav');
        if (nav) menu.innerHTML = nav.innerHTML;
        document.body.appendChild(menu);
    }

    burger.addEventListener('click', () => {
        menu.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
        if (!burger.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove('open');
        }
    });
})();

// === Подсветка активной ссылки в навигации ===
(function () {
    const links = document.querySelectorAll('.main-nav .nav-link, .mobile-menu .nav-link');
    const path  = window.location.pathname;
    links.forEach(link => {
        const href = link.getAttribute('href') || '';
        if (href && path.startsWith(href.replace('/index.php', ''))) {
            link.classList.add('active');
        }
    });
})();

// === AJAX: лайк ===
function toggleLike(objectType, objectId, btn) {
    fetch('/ajax/toggle_like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: objectType, id: objectId, csrf: csrfToken }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('liked', data.liked);
            const counter = btn.querySelector('.like-count');
            if (counter) counter.textContent = data.count;
        } else if (data.redirect) {
            window.location.href = data.redirect;
        }
    });
}

// === AJAX: избранное ===
function toggleFavorite(objectType, objectId, btn) {
    fetch('/ajax/toggle_favorite.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: objectType, id: objectId, csrf: csrfToken }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('favorited', data.favorited);
            btn.innerHTML = data.favorited ? '⭐ В избранном' : '☆ В избранное';
        } else if (data.redirect) {
            window.location.href = data.redirect;
        }
    });
}

// === Викторина ===
(function () {
    const quizForm = document.getElementById('quiz-form');
    if (!quizForm) return;

    let currentQ   = 0;
    let score       = 0;
    const questions = window.quizQuestions || [];
    const total     = questions.length;

    function showQuestion(idx) {
        const q = questions[idx];
        document.getElementById('q-num').textContent     = `Вопрос ${idx + 1} из ${total}`;
        document.getElementById('q-text').textContent    = q.question;
        document.getElementById('progress-bar').style.width = ((idx / total) * 100) + '%';

        const opts = document.querySelectorAll('.quiz-option');
        const letters = ['a', 'b', 'c', 'd'];
        opts.forEach((opt, i) => {
            opt.className = 'quiz-option';
            opt.dataset.answer = letters[i];
            opt.querySelector('.opt-text').textContent = q['option_' + letters[i]];
            opt.onclick = () => selectOption(opt, letters[i], q.correct_answer);
        });

        document.getElementById('next-btn').style.display = 'none';
    }

    function selectOption(el, chosen, correct) {
        if (el.parentElement.querySelector('.correct, .wrong')) return;
        document.querySelectorAll('.quiz-option').forEach(o => {
            o.onclick = null;
            if (o.dataset.answer === correct) o.classList.add('correct');
        });
        if (chosen === correct) {
            el.classList.add('correct');
            score++;
        } else {
            el.classList.add('wrong');
        }
        document.getElementById('next-btn').style.display = 'block';
    }

    const nextBtn = document.getElementById('next-btn');
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            currentQ++;
            if (currentQ < total) {
                showQuestion(currentQ);
            } else {
                document.getElementById('progress-bar').style.width = '100%';
                document.getElementById('quiz-question-block').style.display = 'none';
                document.getElementById('quiz-result-block').style.display   = 'block';
                document.getElementById('result-score').textContent = score;
                document.getElementById('result-total').textContent = total;
                document.getElementById('hidden-score').value = score;
                document.getElementById('hidden-total').value = total;
            }
        });
    }

    if (questions.length > 0) showQuestion(0);
})();

// === Плавное появление элементов ===
(function () {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity   = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.card, .fact-card, .stat-item').forEach(el => {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
})();
