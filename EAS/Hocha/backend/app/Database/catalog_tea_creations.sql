INSERT IGNORE INTO categories (name, description) VALUES
 ('Tea Fizz', 'Teh dengan buah dan soda.'),
 ('Tea Blend & Float', 'Minuman blender dan float berbahan teh.'),
 ('Dessert Teh', 'Hidangan manis dengan matcha, hojicha, atau teh hitam.');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Yuzu Sencha Fizz', 'Sencha dingin dengan yuzu, soda, dan es.', 30000, 'tea19.webp', 1
FROM categories c
WHERE c.name = 'Tea Fizz'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Yuzu Sencha Fizz');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Passionfruit Oolong Fizz', 'Oolong seduh dingin, markisa, dan soda.', 32000, 'tea20.webp', 1
FROM categories c
WHERE c.name = 'Tea Fizz'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Passionfruit Oolong Fizz');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Lychee Jasmine Fizz', 'Teh melati, leci, dan soda dengan aroma ringan.', 29000, 'tea21.webp', 1
FROM categories c
WHERE c.name = 'Tea Fizz'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Lychee Jasmine Fizz');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Black Tea Tonic', 'Teh hitam pekat, tonic water, dan kulit lemon.', 28000, 'tea22.webp', 1
FROM categories c
WHERE c.name = 'Tea Fizz'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Black Tea Tonic');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Matcha Mango Smoothie', 'Mangga dan yoghurt diblender, dengan lapisan matcha di atasnya.', 35000, 'tea23.webp', 1
FROM categories c
WHERE c.name = 'Tea Blend & Float'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Matcha Mango Smoothie');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Strawberry Hojicha Blend', 'Hojicha sangrai diblender dengan susu, stroberi, dan es.', 34000, 'tea24.webp', 1
FROM categories c
WHERE c.name = 'Tea Blend & Float'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Strawberry Hojicha Blend');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Earl Grey Vanilla Float', 'Earl Grey dingin dengan satu scoop es krim vanila.', 35000, 'tea25.webp', 1
FROM categories c
WHERE c.name = 'Tea Blend & Float'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Earl Grey Vanilla Float');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Taro Matcha Cream', 'Susu talas dingin dengan krim matcha di atasnya.', 34000, 'tea26.webp', 1
FROM categories c
WHERE c.name = 'Tea Blend & Float'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Taro Matcha Cream');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Matcha Basque Cheesecake', 'Satu potong cheesecake Basque dengan matcha dan permukaan karamel.', 38000, 'tea27.webp', 1
FROM categories c
WHERE c.name = 'Dessert Teh'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Matcha Basque Cheesecake');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Hojicha Panna Cotta', 'Panna cotta lembut dengan hojicha sangrai.', 30000, 'tea28.webp', 1
FROM categories c
WHERE c.name = 'Dessert Teh'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Hojicha Panna Cotta');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Black Tea Pudding', 'Puding teh hitam dengan karamel cair.', 26000, 'tea29.webp', 1
FROM categories c
WHERE c.name = 'Dessert Teh'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Black Tea Pudding');

INSERT INTO menu_items (category_id, name, description, price, image, active)
SELECT c.id, 'Earl Grey Tiramisu', 'Biskuit yang diseduh Earl Grey, krim mascarpone, dan taburan kakao.', 36000, 'tea30.webp', 1
FROM categories c
WHERE c.name = 'Dessert Teh'
  AND NOT EXISTS (SELECT 1 FROM menu_items mi WHERE mi.name = 'Earl Grey Tiramisu');
