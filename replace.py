import re

files = [
    r'C:\xampp\htdocs\Talentia_g\resources\views\layouts\app.blade.php',
    r'C:\xampp\htdocs\Talentia_g\resources\views\welcome.blade.php',
    r'C:\xampp\htdocs\Talentia_g\resources\views\features.blade.php',
    r'C:\xampp\htdocs\Talentia_g\resources\views\about.blade.php',
    r'C:\xampp\htdocs\Talentia_g\resources\views\contact.blade.php'
]

def replace_rgba(match, var_name):
    alpha = float(match.group(1))
    percent = int(alpha * 100) if alpha * 100 % 1 == 0 else round(alpha * 100, 1)
    return f'color-mix(in srgb, var({var_name}) {percent}%, transparent)'

for path in files:
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()

    if not path.endswith('app.blade.php'):
        # Remove local :root block safely
        content = re.sub(r':root\s*\{[^}]+\}', '', content)
    else:
        new_root = '''        :root {
            /* Light Mode Default */
            --color-ink: #f8f9fa;
            --color-surface: #ffffff;
            --color-chalk: #0f172a;
            --color-rust: #b83228;
            --color-rust-dark: #9c2920;
            --color-accent: #2563eb;
            --shadow-color: rgba(0, 0, 0, 0.15);
            --tl-transition: all 0.25s ease-out;
            --art-grain: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='200' height='200' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --color-ink: #07070c;
                --color-surface: #100f16;
                --color-chalk: #f0ede8;
                --color-rust: #b83228;
                --color-rust-dark: #9c2920;
                --color-accent: #2563eb;
                --shadow-color: rgba(0, 0, 0, 1);
                --art-grain: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='200' height='200' filter='url(%23n)' opacity='0.08'/%3E%3C/svg%3E");
            }
        }'''
        content = re.sub(r':root\s*\{.*?\}(?=\s*\*, \*\:\:before)', new_root, content, flags=re.DOTALL)

    # Specific colors to vars
    content = content.replace('var(--art-ink)', 'var(--color-ink)')
    content = content.replace('var(--art-chalk)', 'var(--color-chalk)')
    content = content.replace('var(--art-rust)', 'var(--color-rust)')
    content = content.replace('var(--art-rust-dim)', 'color-mix(in srgb, var(--color-rust) 12%, transparent)')
    content = content.replace('var(--art-line)', 'color-mix(in srgb, var(--color-chalk) 8%, transparent)')
    content = content.replace('var(--art-line-strong)', 'color-mix(in srgb, var(--color-chalk) 18%, transparent)')
    content = content.replace('var(--line)', 'color-mix(in srgb, var(--color-chalk) 7%, transparent)')
    content = content.replace('var(--line-s)', 'color-mix(in srgb, var(--color-chalk) 13%, transparent)')
    content = content.replace('var(--rust-dim)', 'color-mix(in srgb, var(--color-rust) 12%, transparent)')
    content = content.replace('var(--rust-glow)', 'color-mix(in srgb, var(--color-rust) 25%, transparent)')
    content = content.replace('var(--chalk)', 'var(--color-chalk)')
    content = content.replace('var(--ink)', 'var(--color-ink)')
    content = content.replace('var(--rust)', 'var(--color-rust)')

    # Text / Chalk
    content = re.sub(r'rgba\(\s*240\s*,\s*237\s*,\s*232\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-chalk'), content)
    content = re.sub(r'rgba\(\s*229\s*,\s*231\s*,\s*235\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-chalk'), content)
    content = re.sub(r'#f0ede8', 'var(--color-chalk)', content, flags=re.IGNORECASE)
    content = re.sub(r'#e5e7eb', 'var(--color-chalk)', content, flags=re.IGNORECASE)
    
    # Backgrounds / Ink
    content = re.sub(r'rgba\(\s*15\s*,\s*23\s*,\s*42\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-ink'), content)
    content = re.sub(r'rgba\(\s*17\s*,\s*24\s*,\s*39\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-ink'), content)
    content = re.sub(r'#0F172A', 'var(--color-ink)', content, flags=re.IGNORECASE)
    content = re.sub(r'#111827', 'var(--color-ink)', content, flags=re.IGNORECASE)
    content = re.sub(r'#07070c', 'var(--color-ink)', content, flags=re.IGNORECASE)
    
    # Surfaces
    content = re.sub(r'rgba\(\s*10\s*,\s*10\s*,\s*15\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-surface'), content)
    content = re.sub(r'rgba\(\s*12\s*,\s*11\s*,\s*18\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-surface'), content)
    content = re.sub(r'rgba\(\s*20\s*,\s*18\s*,\s*28\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-surface'), content)
    content = re.sub(r'rgba\(\s*7\s*,\s*7\s*,\s*12\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-surface'), content)
    content = re.sub(r'rgba\(\s*6\s*,\s*5\s*,\s*10\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-surface'), content)
    
    # Rust
    content = re.sub(r'rgba\(\s*192\s*,\s*57\s*,\s*43\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-rust'), content)
    content = re.sub(r'rgba\(\s*184\s*,\s*50\s*,\s*40\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-rust'), content)
    content = re.sub(r'#c0392b', 'var(--color-rust)', content, flags=re.IGNORECASE)
    content = re.sub(r'#b83228', 'var(--color-rust)', content, flags=re.IGNORECASE)
    content = re.sub(r'#9c2920', 'var(--color-rust-dark)', content, flags=re.IGNORECASE)
    content = re.sub(r'#a93226', 'var(--color-rust-dark)', content, flags=re.IGNORECASE)
    
    # Shadow
    content = re.sub(r'rgba\(\s*0\s*,\s*0\s*,\s*0\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--shadow-color'), content)
    
    # Accent (Blue)
    content = re.sub(r'rgba\(\s*37\s*,\s*99\s*,\s*235\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-accent'), content)
    content = re.sub(r'rgba\(\s*25\s*,\s*50\s*,\s*150\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-accent'), content)
    content = re.sub(r'rgba\(\s*30\s*,\s*55\s*,\s*160\s*,\s*([0-9.]+)\s*\)', lambda m: replace_rgba(m, '--color-accent'), content)

    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)
