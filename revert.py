import re

files = [
    r'resources/views/welcome.blade.php',
    r'resources/views/features.blade.php',
    r'resources/views/about.blade.php',
    r'resources/views/contact.blade.php'
]

local_root = """        :root {
            --ink:        #07070c;
            --chalk:      #f0ede8;
            --rust:       #b83228;
            --rust-dim:   rgba(184, 50, 40, 0.12);
            --rust-glow:  rgba(184, 50, 40, 0.28);
            --line:       rgba(240, 237, 232, 0.07);
            --line-s:     rgba(240, 237, 232, 0.14);
        }"""

def get_restorer(is_app=False):
    def restore_rgba(match):
        var_name = match.group(1)
        percent = float(match.group(2))
        alpha = percent / 100.0
        alpha_str = f"{alpha:g}"
        
        if is_app:
            if var_name == '--color-chalk': rgb = '240, 237, 232'
            elif var_name == '--color-ink': rgb = '15, 23, 42'
            elif var_name == '--color-surface': rgb = '30, 41, 59'
            elif var_name == '--color-rust': rgb = '192, 57, 43'
            elif var_name == '--shadow-color': rgb = '15, 23, 42'
            elif var_name == '--color-accent': rgb = '37, 99, 235'
            else: rgb = '0, 0, 0'
        else:
            if var_name == '--color-chalk': rgb = '240, 237, 232'
            elif var_name == '--color-ink': rgb = '7, 7, 12'
            elif var_name == '--color-surface': rgb = '10, 10, 15'
            elif var_name == '--color-rust': rgb = '184, 50, 40'
            elif var_name == '--shadow-color': rgb = '0, 0, 0'
            elif var_name == '--color-accent': rgb = '30, 60, 160'
            else: rgb = '0, 0, 0'
            
        return f'rgba({rgb}, {alpha_str})'
    return restore_rgba

for path in files:
    try:
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()

        if "VARIABLES LOCALES\n    ========================================================= */\n\n" in content:
            content = content.replace("VARIABLES LOCALES\n    ========================================================= */\n\n", 
                                      f"VARIABLES LOCALES\n    ========================================================= */\n{local_root}\n\n")

        content = re.sub(r'color-mix\(\s*in srgb,\s*var\((--[\w-]+)\)\s*([0-9.]+)(?:%|)\s*,\s*transparent\s*\)', get_restorer(False), content)

        content = content.replace('var(--color-chalk)', 'var(--chalk)')
        content = content.replace('var(--color-ink)', 'var(--ink)')
        content = content.replace('var(--color-rust)', 'var(--rust)')
        content = content.replace('var(--color-rust-dark)', '#9c2920')
        content = content.replace('var(--color-accent)', 'var(--tl-accent)')

        with open(path, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f"Processed {path}")
    except Exception as e:
        print(f"Error on {path}: {e}")

# Now app.blade.php
app_path = r'resources/views/layouts/app.blade.php'
try:
    with open(app_path, 'r', encoding='utf-8') as f:
        app_content = f.read()

    new_root = '''        :root {
            --tl-primary: #0F172A;
            --tl-accent: #2563eb;
            --tl-accent-soft: rgba(37, 99, 235, 0.18);
            --tl-accent-hover: #1d4ed8;
            --tl-bg: #0F172A;
            --tl-bg-alt: radial-gradient(circle at top left, #1E293B 0, #0F172A 40%, #020617 100%);
            --tl-surface: rgba(30, 41, 59, 0.88);
            --tl-surface-soft: rgba(30, 41, 59, 0.7);
            --tl-surface-elevated: rgba(30, 41, 59, 0.95);
            --tl-text-main: #e5e7eb;
            --tl-text-white: #9ca3af;
            --tl-border: rgba(148, 163, 184, 0.35);
            --tl-radius: 16px;
            --tl-radius-pill: 999px;
            --tl-shadow-sm: 0 18px 45px rgba(15, 23, 42, 0.45);
            --tl-shadow: 0 24px 70px rgba(15, 23, 42, 0.75);
            --tl-shadow-soft: 0 18px 60px rgba(15, 23, 42, 0.6);
            --tl-transition: all 0.25s ease-out;

            /* — Design artistique — */
            --art-ink: #111827;
            --art-chalk: #f0ede8;
            --art-rust: #c0392b;
            --art-rust-dim: rgba(192, 57, 43, 0.15);
            --art-line: rgba(240, 237, 232, 0.08);
            --art-line-strong: rgba(240, 237, 232, 0.18);
            --art-grain: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='200' height='200' filter='url(%23n)' opacity='0.06'/%3E%3C/svg%3E");
        }'''

    app_content = re.sub(r':root\s*\{.*?\}(?=\s*\*, \*\:\:before)', new_root + "\n\n        ", app_content, flags=re.DOTALL)

    app_content = re.sub(r'color-mix\(\s*in srgb,\s*var\((--[\w-]+)\)\s*([0-9.]+)(?:%|)\s*,\s*transparent\s*\)', get_restorer(True), app_content)

    app_content = app_content.replace('var(--color-ink)', 'var(--art-ink)')
    app_content = app_content.replace('var(--color-chalk)', 'var(--art-chalk)')
    app_content = app_content.replace('var(--color-rust)', 'var(--art-rust)')
    app_content = app_content.replace('var(--color-rust-dark)', 'var(--tl-accent-hover)')
    app_content = app_content.replace('var(--color-accent)', 'var(--tl-accent)')

    with open(app_path, 'w', encoding='utf-8') as f:
        f.write(app_content)
    print(f"Processed {app_path}")
except Exception as e:
    print(f"Error on {app_path}: {e}")
