<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Веб-технології') · Конспект</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #EEF2F6;
            --surface: #FFFFFF;
            --ink: #17212B;
            --ink-soft: #4A5868;
            --line: #D7DFE8;
            --link: #1F3FD0;       /* класичний синій гіперпосилання */
            --visited: #6A2FA0;    /* фіолетовий відвіданого лінка */
            --ok: #1A7A4A;
            --ok-bg: #E4F4EB;
            --bad: #B3261E;
            --bad-bg: #FBEAE8;
            --mark: #FFE38F;
            --code-bg: #101826;
            --code-ink: #DCE6F2;
            --radius: 10px;
            --font-display: "Space Grotesk", sans-serif;
            --font-body: "Source Serif 4", Georgia, serif;
            --font-mono: "JetBrains Mono", monospace;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            * { animation: none !important; transition: none !important; }
        }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: var(--font-body);
            font-size: 17px;
            line-height: 1.65;
        }
        a { color: var(--link); text-underline-offset: 3px; }
        a:visited { color: var(--visited); }
        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--link);
            outline-offset: 2px;
        }

        .site-header {
            border-bottom: 1px solid var(--line);
            background: var(--surface);
        }
        .site-header .inner {
            max-width: 1100px; margin: 0 auto; padding: 14px 24px;
            display: flex; align-items: baseline; gap: 14px; flex-wrap: wrap;
        }
        .brand {
            font-family: var(--font-mono); font-weight: 600; font-size: 15px;
            color: var(--ink); text-decoration: none;
        }
        .brand:visited { color: var(--ink); }
        .brand .tag { color: var(--link); }
        .site-header .sub {
            font-family: var(--font-display); font-size: 13px; color: var(--ink-soft);
            letter-spacing: .04em; text-transform: uppercase;
        }

        main { max-width: 1100px; margin: 0 auto; padding: 36px 24px 90px; }

        h1, h2, h3 { font-family: var(--font-display); line-height: 1.2; }
        h1 { font-size: clamp(28px, 4.5vw, 42px); margin: 8px 0 10px; }
        h2 { font-size: 24px; margin: 0 0 12px; }
        h3 { font-size: 18px; margin: 24px 0 8px; }

        /* фірмовий елемент: ярлики у вигляді html-тегів */
        .tagchip {
            font-family: var(--font-mono); font-size: 13px; color: var(--link);
            background: #E9EEFB; border: 1px solid #C9D4F4;
            padding: 2px 9px; border-radius: 6px; white-space: nowrap;
        }
        .tagchip::before { content: "<"; opacity: .55; }
        .tagchip::after  { content: ">"; opacity: .55; }

        .lead { font-size: 19px; color: var(--ink-soft); max-width: 62ch; }

        /* ---- картки лекцій на головній ---- */
        .lecture-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 18px; margin-top: 28px; }
        .lecture-card {
            background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
            padding: 20px 22px; display: flex; flex-direction: column; gap: 10px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .lecture-card:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(23,33,43,.08); }
        .lecture-card .num { font-family: var(--font-mono); font-size: 13px; color: var(--ink-soft); }
        .lecture-card h2 { font-size: 19px; margin: 0; }
        .lecture-card h2 a { text-decoration: none; color: var(--ink); }
        .lecture-card h2 a:visited { color: var(--ink); }
        .lecture-card h2 a:hover { color: var(--link); text-decoration: underline; }
        .lecture-card p { margin: 0; font-size: 15px; color: var(--ink-soft); }
        .lecture-card .topics { display: flex; flex-wrap: wrap; gap: 6px; margin-top: auto; padding-top: 8px; }

        /* ---- сторінка лекції ---- */
        .lecture-layout { display: grid; grid-template-columns: 230px 1fr; gap: 40px; }
        @media (max-width: 880px) { .lecture-layout { grid-template-columns: 1fr; } .topic-nav { position: static !important; } }
        .topic-nav {
            position: sticky; top: 20px; align-self: start;
            font-family: var(--font-display); font-size: 14px;
        }
        .topic-nav .label { font-family: var(--font-mono); font-size: 12px; color: var(--ink-soft); margin-bottom: 10px; }
        .topic-nav ol { list-style: none; margin: 0; padding: 0; border-left: 2px solid var(--line); }
        .topic-nav li a {
            display: block; padding: 7px 0 7px 14px; color: var(--ink-soft); text-decoration: none;
            border-left: 2px solid transparent; margin-left: -2px;
        }
        .topic-nav li a:visited { color: var(--ink-soft); }
        .topic-nav li a:hover { color: var(--link); border-left-color: var(--link); }

        .topic {
            background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
            padding: 30px 34px; margin-bottom: 30px;
        }
        @media (max-width: 600px) { .topic { padding: 22px 18px; } }
        .topic > p, .topic li { max-width: 68ch; }
        .topic mark { background: var(--mark); padding: 0 3px; border-radius: 3px; }

        pre {
            background: var(--code-bg); color: var(--code-ink);
            font-family: var(--font-mono); font-size: 14px; line-height: 1.55;
            padding: 16px 18px; border-radius: 8px; overflow-x: auto;
        }
        code { font-family: var(--font-mono); font-size: .92em; }
        p code, li code, td code { background: #E7EDF4; padding: 1px 5px; border-radius: 4px; }

        table.t { border-collapse: collapse; width: 100%; margin: 14px 0; font-size: 15px; }
        table.t th, table.t td { border: 1px solid var(--line); padding: 8px 12px; text-align: left; vertical-align: top; }
        table.t th { font-family: var(--font-display); background: #F4F7FA; }

        /* ---- блоки самоперевірки ---- */
        .check-block { border-top: 1px dashed var(--line); margin-top: 28px; padding-top: 20px; }
        .check-block > .label { margin-bottom: 14px; }

        .quiz-q { margin: 0 0 22px; }
        .quiz-q .qtext { font-weight: 600; margin: 0 0 8px; }
        .quiz-q label {
            display: flex; gap: 10px; align-items: flex-start;
            padding: 9px 12px; border: 1px solid var(--line); border-radius: 8px;
            margin-bottom: 7px; cursor: pointer; font-size: 16px;
        }
        .quiz-q label:hover { border-color: var(--link); }
        .quiz-q input[type=radio] { margin-top: 4px; accent-color: var(--link); }
        .quiz-q.is-correct label.chosen { border-color: var(--ok); background: var(--ok-bg); }
        .quiz-q.is-wrong   label.chosen { border-color: var(--bad); background: var(--bad-bg); }
        .quiz-q .verdict { font-family: var(--font-display); font-size: 14px; margin: 6px 0 0; display: none; }
        .quiz-q .verdict.show { display: block; }
        .quiz-q .verdict .v-ok  { color: var(--ok); }
        .quiz-q .verdict .v-bad { color: var(--bad); }
        .quiz-q .explain { font-size: 15px; color: var(--ink-soft); margin: 4px 0 0; display: none; }
        .quiz-q .explain.show { display: block; }

        button.btn {
            font-family: var(--font-display); font-size: 14px; font-weight: 700;
            background: var(--link); color: #fff; border: none; border-radius: 8px;
            padding: 9px 18px; cursor: pointer;
        }
        button.btn:hover { background: #1733A8; }
        button.btn.ghost { background: transparent; color: var(--link); border: 1px solid var(--link); }
        button.btn.ghost:hover { background: #E9EEFB; }

        .open-q textarea {
            width: 100%; min-height: 110px; font-family: var(--font-body); font-size: 16px;
            border: 1px solid var(--line); border-radius: 8px; padding: 12px; resize: vertical;
        }
        .open-q details { margin-top: 10px; }
        .open-q summary { cursor: pointer; font-family: var(--font-display); font-size: 14px; color: var(--link); }
        .open-q .model { background: #F4F7FA; border-left: 3px solid var(--link); padding: 12px 16px; margin-top: 8px; font-size: 15px; }

        .practice { background: #FFF9E8; border: 1px solid #EFDDA1; border-radius: 8px; padding: 16px 20px; margin-top: 18px; }
        .practice .ptitle { font-family: var(--font-display); font-weight: 700; margin: 0 0 6px; }
        .practice details summary { cursor: pointer; font-family: var(--font-display); font-size: 14px; color: var(--link); }

        .pager { display: flex; justify-content: space-between; gap: 16px; margin-top: 10px; font-family: var(--font-display); font-size: 15px; }
        .pager a { text-decoration: none; }
        .pager a:hover { text-decoration: underline; }

        .crumbs { font-family: var(--font-mono); font-size: 13px; color: var(--ink-soft); margin-bottom: 4px; }
        .crumbs a { color: var(--ink-soft); }
    </style>
</head>
<body>
<header class="site-header">
    <div class="inner">
        <a class="brand" href="{{ route('lectures.index') }}">&lt;<span class="tag">web</span>.lectures&gt;</a>
        <span class="sub">Веб-технології та веб-дизайн · конспект із самоперевіркою</span>
    </div>
</header>

<main>
    @yield('content')
</main>

<script>
// Перевірка тестів. Правильний індекс зберігається у data-correct у base64,
// щоб відповідь не впадала в око при випадковому погляді в розмітку.
document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-check]');
    if (!btn) return;

    const q = btn.closest('.quiz-q');
    const chosen = q.querySelector('input[type=radio]:checked');
    const verdict = q.querySelector('.verdict');
    const explain = q.querySelector('.explain');

    q.querySelectorAll('label').forEach(l => l.classList.remove('chosen'));
    q.classList.remove('is-correct', 'is-wrong');

    if (!chosen) {
        verdict.innerHTML = '<span class="v-bad">Спершу обери варіант відповіді.</span>';
        verdict.classList.add('show');
        return;
    }

    chosen.closest('label').classList.add('chosen');
    const correct = parseInt(atob(q.dataset.correct), 10);

    if (parseInt(chosen.value, 10) === correct) {
        q.classList.add('is-correct');
        verdict.innerHTML = '<span class="v-ok">✓ Правильно!</span>';
    } else {
        q.classList.add('is-wrong');
        verdict.innerHTML = '<span class="v-bad">✗ Не зовсім. Спробуй ще раз або відкрий пояснення.</span>';
    }
    verdict.classList.add('show');
    if (explain) explain.classList.add('show');
});
</script>
</body>
</html>
