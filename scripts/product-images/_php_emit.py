def q(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'" if s is not None else 'null'


def dq(s):
    return '"' + s.replace('\\', '\\\\').replace('"', '\\"').replace('$', '\\$').replace('\n', '\\n') + '"'


def num(v, d=2):
    return 'null' if v is None else f'{v:.{d}f}'


out = []
for p in P:
    badge = {'top': '$badgeTop->id', 'dry': '$badgeDry->id', None: 'null'}[p['badge']]
    out += ['            [', f"                'slug' => {q(p['slug'])},", f"                'category' => '{p.get('cat', 'lena')}',",
            f"                'badge_id' => {badge},", f"                'name' => {q(p['name'])},",
            f"                'short_description' => {q(p['short'])},", f"                'description' => {dq(p['desc'])},",
            f"                // Precio origen {num(p['src'])} € (-25% => {num(p['price'])} €)",
            f"                'base_price' => {num(p['price'])},", f"                'compare_at_price' => {num(p['src'])},",
            f"                'price_per_kg' => {num(p['ppk'], 4)},", f"                'cost_per_kwh' => {num(p['kwh'], 4)},",
            f"                'weight_kg' => {num(p['weight'])},", f"                'stock' => {p['stock']},",
            "                'is_featured' => false,", f"                'position' => {p['pos']},", "                'options' => ["]
    for label, w, vol, length, price, cmp_, stock in p['options']:
        out.append(f"                    ['label' => {q(label)}, 'weight_kg' => {num(w)}, 'volume_m3' => {num(vol)}, 'length_cm' => {length if length else 'null'}, 'price' => {num(price)}, 'compare_at_price' => {num(cmp_)}, 'stock' => {stock}],")
    out += ['                ],', "                'images' => ["]
    short = p['name'].split(' (')[0]
    for i in range(p['nimg']):
        alt = ALTS[i].format(n=short)
        out.append(f"                    ['images/products/real-{p['slug']}-{i + 1:02d}.jpg', {q(alt[0].upper() + alt[1:])}, {'true' if i == 0 else 'false'}],")
    out += ['                ],', "                'reviews' => [],", '            ],']

open(os.path.join(ROOT, 'entries3.php.txt'), 'w', encoding='utf-8').write('\n'.join(out) + '\n')
for p in P:
    print(f"'{p['slug']}' => [{p['price']:.2f}, {len(p['options'])}, {p['nimg']}],")
