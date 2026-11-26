# ERD ShopEase Week 12

```mermaid
erDiagram
    categories ||--o{ products : contains
    products ||--o{ product_images : has
    categories {
        int id_category PK
        varchar name
        varchar slug UK
        text description
        datetime created_at
        datetime updated_at
    }
    products {
        int id_product PK
        int id_category FK
        varchar name
        varchar slug UK
        text description
        decimal price
        int stock
        enum status
        datetime created_at
        datetime updated_at
    }
    product_images {
        int id_image PK
        int id_product FK
        varchar image
        tinyint is_primary
        datetime created_at
    }
```

Kedua foreign key memakai `ON UPDATE CASCADE`. Kategori yang masih berisi produk memakai `ON DELETE RESTRICT`; penghapusan produk menghapus baris gambar via `ON DELETE CASCADE`. File unggahan dibersihkan setelah transaksi berhasil. Relasi katalog tidak mengubah tabel `users` Week 11.
