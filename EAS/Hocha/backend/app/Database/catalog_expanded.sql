INSERT IGNORE INTO categories (name, description) VALUES
 ('Matcha', 'Teh hijau bubuk dengan rasa umami.'),
 ('Teh Hitam', 'Seduhan teh hitam dingin atau hangat.'),
 ('Teh Hijau', 'Teh hijau seduh dengan rasa ringan.'),
 ('Racikan Teh', 'Racikan teh sangrai dan teh bunga.'),
 ('Teh Oolong', 'Teh semioksidasi dengan karakter bunga atau sangrai.');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Yuzu Black Tea', 'Teh hitam dingin dengan sentuhan yuzu yang asam dan harum.', 27000, 'tea7.webp', 1
FROM categories c
WHERE c.name = 'Teh Hitam'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Yuzu Black Tea');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Lychee Black Tea', 'Seduhan teh hitam dengan buah leci dan rasa manis yang ringan.', 26000, 'tea8.webp', 1
FROM categories c
WHERE c.name = 'Teh Hitam'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Lychee Black Tea');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Oat Matcha Latte', 'Matcha dikocok dengan susu oat untuk rasa lembut dan gurih.', 34000, 'tea9.webp', 1
FROM categories c
WHERE c.name = 'Matcha'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Oat Matcha Latte');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Usucha Matcha', 'Matcha panas yang dikocok dengan air. Rasa umaminya lebih jelas.', 25000, 'tea10.webp', 1
FROM categories c
WHERE c.name = 'Matcha'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Usucha Matcha');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Genmaicha Seduh', 'Teh hijau dan beras sangrai dengan aroma nasi panggang. Disajikan hangat.', 23000, 'tea11.webp', 1
FROM categories c
WHERE c.name = 'Teh Hijau'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Genmaicha Seduh');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Hibiscus Black Tea', 'Teh hitam dan rosela seduh dingin dengan rasa asam bunga.', 25000, 'tea12.webp', 1
FROM categories c
WHERE c.name = 'Racikan Teh'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Hibiscus Black Tea');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Gula Aren Milk Tea', 'Teh hitam pekat dengan susu dan gula aren. Disajikan dingin.', 28000, 'tea13.webp', 1
FROM categories c
WHERE c.name = 'Teh Hitam'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Gula Aren Milk Tea');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Oolong Cold Brew', 'Oolong seduh dingin dengan aroma panggang ringan dan rasa akhir yang bersih.', 27000, 'tea14.webp', 1
FROM categories c
WHERE c.name = 'Teh Oolong'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Oolong Cold Brew');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Peach Iced Tea', 'Es teh hitam dengan persik dan sedikit jeruk untuk menyeimbangkan manisnya.', 26000, 'tea15.webp', 1
FROM categories c
WHERE c.name = 'Teh Hitam'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Peach Iced Tea');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Mint Sencha', 'Sencha seduh dingin dengan daun min segar.', 24000, 'tea16.webp', 1
FROM categories c
WHERE c.name = 'Teh Hijau'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Mint Sencha');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Sparkling Citrus Matcha', 'Matcha, perasan jeruk, dan soda tawar. Ringan dan sedikit berkarbonasi.', 32000, 'tea17.webp', 1
FROM categories c
WHERE c.name = 'Matcha'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Sparkling Citrus Matcha');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Ginger Black Tea', 'Teh hitam hangat dengan jahe segar dan sedikit madu.', 23000, 'tea18.webp', 1
FROM categories c
WHERE c.name = 'Teh Hitam'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Ginger Black Tea');
