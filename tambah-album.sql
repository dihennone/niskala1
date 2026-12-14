CREATE TABLE referensi_album (
  referensi_id INT NOT NULL,
  kategori_id INT NOT NULL,
  PRIMARY KEY (referensi_id, kategori_id),
  FOREIGN KEY (referensi_id) REFERENCES referensi(id) ON DELETE CASCADE,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO referensi_album (referensi_id, kategori_id)
SELECT id, kategori_id FROM referensi WHERE kategori_id IS NOT NULL;
