INSERT INTO books (isbn,title,author,publisher,year,category,description)
VALUES
('9786020324786','Pemrograman Web Laravel','Abdul Kadir','Informatika',2022,'Teknik Informatika','Buku Laravel untuk pemula sampai menengah'),
('9789793062790','Basis Data','Rosa A.S.','Andi',2021,'Sistem Informasi','Konsep ERD, normalisasi, SQL'),
('9786020492102','Algoritma & Struktur Data','Suyanto','Elex Media',2020,'Teknik Informatika','Struktur data, sorting, searching');

-- 2 eksemplar per buku
INSERT INTO copies (book_id, barcode, status)
SELECT b.id, 'BC-'||b.id||'-1', 'AVAILABLE' FROM books b;
INSERT INTO copies (book_id, barcode, status)
SELECT b.id, 'BC-'||b.id||'-2', 'AVAILABLE' FROM books b;
