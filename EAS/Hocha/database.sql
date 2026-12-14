-- Hōcha. Pilih database kosong sebelum impor.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 email VARCHAR(160) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 phone VARCHAR(16) DEFAULT NULL,
 address VARCHAR(255) DEFAULT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL UNIQUE,
 description VARCHAR(250) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 category_id INT UNSIGNED NOT NULL,
 name VARCHAR(80) NOT NULL,
 description VARCHAR(250) NOT NULL,
 price INT UNSIGNED NOT NULL CHECK (price > 0),
 image VARCHAR(100) NOT NULL DEFAULT '',
 active TINYINT UNSIGNED NOT NULL DEFAULT 1 CHECK (active IN (0,1)),
 FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS carts (
 user_id INT UNSIGNED NOT NULL,
 menu_item_id INT UNSIGNED NOT NULL,
 quantity TINYINT UNSIGNED NOT NULL CHECK (quantity BETWEEN 1 AND 20),
 PRIMARY KEY (user_id, menu_item_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 status ENUM('pending','preparing','completed','cancelled') NOT NULL,
 fulfillment ENUM('pickup','delivery') NOT NULL,
 recipient VARCHAR(80) NOT NULL,
 phone VARCHAR(16) NOT NULL,
 address VARCHAR(255) DEFAULT NULL,
 notes VARCHAR(250) NOT NULL DEFAULT '',
 subtotal INT UNSIGNED NOT NULL,
 delivery_fee INT UNSIGNED NOT NULL,
 total INT UNSIGNED NOT NULL CHECK (total = subtotal + delivery_fee),
 created_at DATETIME NOT NULL,
 completed_at DATETIME DEFAULT NULL,
 paid_at DATETIME DEFAULT NULL,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX idx_status_completed (status, completed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id INT UNSIGNED NOT NULL,
 menu_item_id INT UNSIGNED DEFAULT NULL,
 item_name VARCHAR(80) NOT NULL,
 unit_price INT UNSIGNED NOT NULL,
 quantity TINYINT UNSIGNED NOT NULL CHECK (quantity BETWEEN 1 AND 20),
 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_status_history (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id INT UNSIGNED NOT NULL,
 actor_id INT UNSIGNED NOT NULL,
 status ENUM('pending','preparing','completed','cancelled') NOT NULL,
 created_at DATETIME NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ci_sessions (
 id VARCHAR(128) NOT NULL,
 ip_address VARCHAR(45) NOT NULL,
 timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
 data BLOB NOT NULL,
 PRIMARY KEY (id),
 INDEX ci_sessions_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS uploaded_files (
 filename VARCHAR(64) NOT NULL PRIMARY KEY,
 mime_type VARCHAR(64) NOT NULL,
 data MEDIUMBLOB NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (id, name, description) VALUES
 (1,'Matcha','Teh hijau bubuk dengan rasa umami.'),
 (2,'Teh Hitam','Seduhan teh hitam dingin.'),
 (3,'Teh Hijau','Teh hijau seduh dengan rasa ringan.'),
 (4,'Racikan Teh','Racikan teh sangrai dan teh bunga.');

INSERT IGNORE INTO menu_items (id,category_id,name,description,price,image,active) VALUES
 (1,1,'Iced Matcha Latte','Matcha yang dikocok bersama susu segar, disajikan dingin.',29000,'tea1.webp',1),
 (2,2,'Black Lemon Tea','Teh hitam dingin dengan perasan dan irisan lemon.',22000,'tea2.webp',1),
 (3,3,'Sencha Cold Brew','Teh hijau sencha seduh dingin dengan rasa vegetal yang ringan.',24000,'tea3.webp',1),
 (4,4,'Hojicha Latte','Teh hijau sangrai dengan susu segar dan aroma kacang panggang.',29000,'tea4.webp',1),
 (5,1,'Strawberry Matcha','Matcha, susu segar, dan purée stroberi dalam satu gelas.',33000,'tea5.webp',1),
 (6,4,'Iced Jasmine Tea','Seduhan teh melati dingin dengan aroma bunga yang lembut.',20000,'tea6.webp',1);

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

UPDATE menu_items
SET description = 'Umami matcha berpadu dengan susu segar yang lembut. Disajikan dingin dengan rasa teh yang tetap terasa.'
WHERE name = 'Iced Matcha Latte' AND BINARY description = BINARY 'Matcha yang dikocok bersama susu segar, disajikan dingin.';

UPDATE menu_items
SET description = 'Teh hitam yang pekat dengan perasan dan irisan lemon. Segar di awal, dengan rasa teh yang bertahan.'
WHERE name = 'Black Lemon Tea' AND BINARY description = BINARY 'Teh hitam dingin dengan perasan dan irisan lemon.';

UPDATE menu_items
SET description = 'Sencha seduh dingin dengan aroma daun hijau segar. Ringan di lidah dan lembut di akhir tegukan.'
WHERE name = 'Sencha Cold Brew' AND BINARY description = BINARY 'Teh hijau sencha seduh dingin dengan rasa vegetal yang ringan.';

UPDATE menu_items
SET description = 'Aroma kacang panggang dari hojicha sangrai bertemu susu segar. Lembut, dengan rasa panggang yang tetap terasa.'
WHERE name = 'Hojicha Latte' AND BINARY description = BINARY 'Teh hijau sangrai dengan susu segar dan aroma kacang panggang.';

UPDATE menu_items
SET description = 'Purée stroberi memberi rasa asam manis, disusul susu segar dan umami matcha. Aduk untuk menikmati ketiganya.'
WHERE name = 'Strawberry Matcha' AND BINARY description = BINARY 'Matcha, susu segar, dan purée stroberi dalam satu gelas.';

UPDATE menu_items
SET description = 'Seduhan melati dingin dengan aroma bunga yang lembut. Rasanya ringan dari tegukan pertama sampai akhir.'
WHERE name = 'Iced Jasmine Tea' AND BINARY description = BINARY 'Seduhan teh melati dingin dengan aroma bunga yang lembut.';

UPDATE menu_items
SET description = 'Wangi kulit jeruk yuzu menyambut di awal. Asam segarnya menyeimbangkan seduhan teh hitam yang pekat.'
WHERE name = 'Yuzu Black Tea' AND BINARY description = BINARY 'Teh hitam dingin dengan sentuhan yuzu yang asam dan harum.';

UPDATE menu_items
SET description = 'Manis ringan dari buah leci mengimbangi rasa teh hitam. Disajikan dingin dengan aroma buah yang lembut.'
WHERE name = 'Lychee Black Tea' AND BINARY description = BINARY 'Seduhan teh hitam dengan buah leci dan rasa manis yang ringan.';

UPDATE menu_items
SET description = 'Matcha dikocok bersama susu oat. Teksturnya lembut, dengan rasa gurih oat dan umami teh hijau.'
WHERE name = 'Oat Matcha Latte' AND BINARY description = BINARY 'Matcha dikocok dengan susu oat untuk rasa lembut dan gurih.';

UPDATE menu_items
SET description = 'Matcha dikocok dengan air panas hingga berbusa tipis. Nikmati rasa daun teh dan umaminya dalam seduhan hangat.'
WHERE name = 'Usucha Matcha' AND BINARY description = BINARY 'Matcha panas yang dikocok dengan air. Rasa umaminya lebih jelas.';

UPDATE menu_items
SET description = 'Teh hijau diseduh hangat bersama beras sangrai. Aroma nasi panggang memberi karakter gurih pada setiap tegukan.'
WHERE name = 'Genmaicha Seduh' AND BINARY description = BINARY 'Teh hijau dan beras sangrai dengan aroma nasi panggang. Disajikan hangat.';

UPDATE menu_items
SET description = 'Rosela memberi warna merah dan rasa asam bunga yang segar. Seduhan teh hitam membuat rasanya lebih dalam.'
WHERE name = 'Hibiscus Black Tea' AND BINARY description = BINARY 'Teh hitam dan rosela seduh dingin dengan rasa asam bunga.';

UPDATE menu_items
SET description = 'Teh hitam pekat, susu, dan gula aren dengan wangi karamel. Disajikan dingin dengan tekstur lembut.'
WHERE name = 'Gula Aren Milk Tea' AND BINARY description = BINARY 'Teh hitam pekat dengan susu dan gula aren. Disajikan dingin.';

UPDATE menu_items
SET description = 'Oolong seduh dingin dengan wangi panggang yang halus. Ringan di lidah dengan rasa akhir yang bersih.'
WHERE name = 'Oolong Cold Brew' AND BINARY description = BINARY 'Oolong seduh dingin dengan aroma panggang ringan dan rasa akhir yang bersih.';

UPDATE menu_items
SET description = 'Manis persik bertemu teh hitam dingin. Sedikit jeruk memberi sentuhan asam di akhir tegukan.'
WHERE name = 'Peach Iced Tea' AND BINARY description = BINARY 'Es teh hitam dengan persik dan sedikit jeruk untuk menyeimbangkan manisnya.';

UPDATE menu_items
SET description = 'Sencha seduh dingin dengan daun mint segar. Aroma mint terasa lebih dulu, disusul rasa daun teh hijau.'
WHERE name = 'Mint Sencha' AND BINARY description = BINARY 'Sencha seduh dingin dengan daun min segar.';

UPDATE menu_items
SET description = 'Perasan jeruk dan gelembung soda meringankan rasa matcha. Segar dengan umami teh hijau di akhir.'
WHERE name = 'Sparkling Citrus Matcha' AND BINARY description = BINARY 'Matcha, perasan jeruk, dan soda tawar. Ringan dan sedikit berkarbonasi.';

UPDATE menu_items
SET description = 'Seduhan teh hitam hangat dengan jahe segar yang menghangatkan tenggorokan dan sentuhan manis madu.'
WHERE name = 'Ginger Black Tea' AND BINARY description = BINARY 'Teh hitam hangat dengan jahe segar dan sedikit madu.';

UPDATE menu_items
SET description = 'Sencha ringan bertemu yuzu yang asam dan harum. Gelembung soda membuatnya terasa renyah dan segar.'
WHERE name = 'Yuzu Sencha Fizz' AND BINARY description = BINARY 'Sencha dingin dengan yuzu, soda, dan es.';

UPDATE menu_items
SET description = 'Asam tropis markisa muncul bersama gelembung soda, lalu disusul rasa panggang halus dari oolong dingin.'
WHERE name = 'Passionfruit Oolong Fizz' AND BINARY description = BINARY 'Oolong seduh dingin, markisa, dan soda.';

UPDATE menu_items
SET description = 'Wangi melati dan manis ringan leci berpadu dengan soda dingin. Ringan dan segar sampai tegukan terakhir.'
WHERE name = 'Lychee Jasmine Fizz' AND BINARY description = BINARY 'Teh melati, leci, dan soda dengan aroma ringan.';

UPDATE menu_items
SET description = 'Teh hitam pekat dengan gelembung tonic yang sedikit pahit. Kulit lemon memberi wangi jeruk di setiap tegukan.'
WHERE name = 'Black Tea Tonic' AND BINARY description = BINARY 'Teh hitam pekat, tonic water, dan kulit lemon.';

UPDATE menu_items
SET description = 'Mangga dan yoghurt diblender hingga kental, lalu dilapisi matcha. Manis buah dan umami teh berpadu saat diaduk.'
WHERE name = 'Matcha Mango Smoothie' AND BINARY description = BINARY 'Mangga dan yoghurt diblender, dengan lapisan matcha di atasnya.';

UPDATE menu_items
SET description = 'Hojicha sangrai diblender bersama susu, es, dan stroberi. Lembut dan dingin, dengan asam buah serta aroma panggang.'
WHERE name = 'Strawberry Hojicha Blend' AND BINARY description = BINARY 'Hojicha sangrai diblender dengan susu, stroberi, dan es.';

UPDATE menu_items
SET description = 'Earl Grey dingin beraroma bergamot dengan satu scoop es krim vanila yang perlahan meleleh ke dalam seduhan.'
WHERE name = 'Earl Grey Vanilla Float' AND BINARY description = BINARY 'Earl Grey dingin dengan satu scoop es krim vanila.';

UPDATE menu_items
SET description = 'Susu talas dingin yang lembut dengan lapisan krim matcha. Manis talas bertemu umami teh hijau saat diaduk.'
WHERE name = 'Taro Matcha Cream' AND BINARY description = BINARY 'Susu talas dingin dengan krim matcha di atasnya.';

UPDATE menu_items
SET description = 'Bagian atasnya berkaramel, bagian tengahnya lembut. Matcha memberi umami yang menyeimbangkan rasa keju.'
WHERE name = 'Matcha Basque Cheesecake' AND BINARY description = BINARY 'Satu potong cheesecake Basque dengan matcha dan permukaan karamel.';

UPDATE menu_items
SET description = 'Panna cotta bertekstur lembut dengan aroma kacang panggang dari hojicha. Rasa sangrainya tertinggal setelah suapan.'
WHERE name = 'Hojicha Panna Cotta' AND BINARY description = BINARY 'Panna cotta lembut dengan hojicha sangrai.';

UPDATE menu_items
SET description = 'Puding teh hitam yang lembut dengan siraman karamel cair. Rasa teh menyeimbangkan manis karamelnya.'
WHERE name = 'Black Tea Pudding' AND BINARY description = BINARY 'Puding teh hitam dengan karamel cair.';

UPDATE menu_items
SET description = 'Lapisan biskuit beraroma bergamot, krim mascarpone yang lembut, dan taburan kakao dengan sentuhan pahit.'
WHERE name = 'Earl Grey Tiramisu' AND BINARY description = BINARY 'Biskuit yang diseduh Earl Grey, krim mascarpone, dan taburan kakao.';
