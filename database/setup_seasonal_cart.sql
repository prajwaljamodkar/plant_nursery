-- ================================================================
-- Flora Heaven - Database Setup: Seasonal Plants + Cart System
-- Run this file in phpMyAdmin or MySQL CLI
-- ================================================================

-- 1. Create cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- 2. Add 'season' column to products table if not exists
ALTER TABLE products ADD COLUMN IF NOT EXISTS season VARCHAR(20) DEFAULT NULL;

-- 2b. Modify image column size to accommodate longer external URLs
ALTER TABLE products MODIFY COLUMN image VARCHAR(500) NOT NULL;

-- 3. Insert seasonal plants with REAL image URLs
INSERT INTO products (name, description, price, image, category_id, stock, season) VALUES
('Fiddle Leaf Fig', 
 'The Fiddle Leaf Fig (Ficus lyrata) is a stunning tropical plant known for its large, glossy, violin-shaped leaves. Perfect for bright rooms, this easy-care indoor plant adds a dramatic focal point to any space. It thrives in summer warmth and bright indirect light.', 
 499, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCw2fl4gzrhv291n-jqYxJAZPX_L6rotxVhvf7lgTDBQ1jkOFTaoNfMkvGNt-xAz1PyZI6NQgyxW9s9SaLGUdke-bPqQ-rMgGIy1OUnvvnpaJLEsm5OxDuJfqfsK3tVJWJR6ZW84M6XgKOtLw8ftcuJVl9iCTZLXGAFfPtgwvtl2xCQLczFAdvuFdEkDH3RSSerFFOBTiVCaCftadV0MqcE9e2Wrks498BcI2I25akNai6y7ZBZl23OZ0kvBfcLGnXcQ9o1AoVuRTY', 1, 25, 'summer'),

('Pinstripe Calathea', 
 'Calathea ornata, the Pinstripe Calathea, features dark green leaves adorned with striking pink pinstripes. This stunning tropical plant is perfect for adding a pop of color to shaded spots. Medium care level — keep the soil moist and mist regularly in summer.', 
 650, 'https://lh3.googleusercontent.com/aida-public/AB6AXuC0rE9IQrcUn3q_0uOi2VtNrPyG0lAhZOkwpdeBkumtf_Q4RPLMMiGh1dgvdjEhdrkUoRBj-xLvel5CQYR8V4bgXIY40aWOHhnnJvPmsE3DaRkRnCpyL5u3phURAN3XYYIi-tW3auFipcUfbSlZ2Oe-_cPVvG3HPiAszaQb_X-ACSdSPpkLKCEnDYV9E7DuSwMAAKhvaM-9gyy9boFRJV8CtKnN43xX1LUe5UK4JwpZOXtCZ2e4SjrHG27aeLQcZ4enb7dJekBntwI', 1, 18, 'summer'),

('Swiss Cheese Plant', 
 'The iconic Monstera deliciosa, known as the Swiss Cheese Plant, is beloved for its dramatic split leaves and easy-going nature. A true statement piece that thrives in warm summer months. Give it bright, indirect light and watch it grow into a magnificent specimen.', 
 380, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDIFKRnEE9SQuRcWQlg4AzH8tdx1Y5V9mlLJI0D2s5E7_5eO2HFFMU1NXaRfW6wckgkCNmIUPiy3f0_mFCCNUpR5ncyJ421I4Itrux0O6tMv-CIzjmaKcRpRLZQZ7ML3JnsEPNNj1DBjF3pSq7gdqc3Cxrij0tHRQS69GjGxKjooc0siwPCy49fjKb27Tof4_uqDXNK9zDHNQ6A7UxPujhWAcQkBiYiCnZYYu-1Z_ZW_dwgG04rroHy6H0ooCVpoG1jE1M3KZD_GyY', 1, 30, 'summer'),

('Maidenhair Fern', 
 'The delicate Maidenhair Fern (Adiantum raddianum) features cascading, fan-shaped fronds on thin, dark stems. While it requires more attention — daily misting and consistent moisture — the elegant result is well worth the care. Thrives in humid summer conditions.', 
 280, 'https://lh3.googleusercontent.com/aida-public/AB6AXuAcjnARpRZ5YSwu6tOOD3LtAUT_fW6I-DoAr2HdaHCVrGt8Ittc3ck7aZftLWxNaAQdNfZmAUxuztywP9uHfJiJoLQLuEZVhGP-A49C5xkupXo5QyeO4GJlMmhUupM--4IOQ81vUqfVUdz_KHRWwfoVdHMoiJjUJ_xKGq9Afabm-PYz3D15dUwkoocfMj3ww12DRwl37aRna84ab4kwmTCGDqGYoZtId0BLStvSmus_OXmdBR0tLK0x6lklqGXLcMXl5N_lYxHE358', 1, 15, 'summer');

-- ================================================================
-- IF YOU ALREADY RAN THE OLD SQL, run this UPDATE instead:
-- ================================================================
-- UPDATE products SET image = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCw2fl4gzrhv291n-jqYxJAZPX_L6rotxVhvf7lgTDBQ1jkOFTaoNfMkvGNt-xAz1PyZI6NQgyxW9s9SaLGUdke-bPqQ-rMgGIy1OUnvvnpaJLEsm5OxDuJfqfsK3tVJWJR6ZW84M6XgKOtLw8ftcuJVl9iCTZLXGAFfPtgwvtl2xCQLczFAdvuFdEkDH3RSSerFFOBTiVCaCftadV0MqcE9e2Wrks498BcI2I25akNai6y7ZBZl23OZ0kvBfcLGnXcQ9o1AoVuRTY' WHERE name = 'Fiddle Leaf Fig';
-- UPDATE products SET image = 'https://lh3.googleusercontent.com/aida-public/AB6AXuC0rE9IQrcUn3q_0uOi2VtNrPyG0lAhZOkwpdeBkumtf_Q4RPLMMiGh1dgvdjEhdrkUoRBj-xLvel5CQYR8V4bgXIY40aWOHhnnJvPmsE3DaRkRnCpyL5u3phURAN3XYYIi-tW3auFipcUfbSlZ2Oe-_cPVvG3HPiAszaQb_X-ACSdSPpkLKCEnDYV9E7DuSwMAAKhvaM-9gyy9boFRJV8CtKnN43xX1LUe5UK4JwpZOXtCZ2e4SjrHG27aeLQcZ4enb7dJekBntwI' WHERE name = 'Pinstripe Calathea';
-- UPDATE products SET image = 'https://lh3.googleusercontent.com/aida-public/AB6AXuDIFKRnEE9SQuRcWQlg4AzH8tdx1Y5V9mlLJI0D2s5E7_5eO2HFFMU1NXaRfW6wckgkCNmIUPiy3f0_mFCCNUpR5ncyJ421I4Itrux0O6tMv-CIzjmaKcRpRLZQZ7ML3JnsEPNNj1DBjF3pSq7gdqc3Cxrij0tHRQS69GjGxKjooc0siwPCy49fjKb27Tof4_uqDXNK9zDHNQ6A7UxPujhWAcQkBiYiCnZYYu-1Z_ZW_dwgG04rroHy6H0ooCVpoG1jE1M3KZD_GyY' WHERE name = 'Swiss Cheese Plant';
-- UPDATE products SET image = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAcjnARpRZ5YSwu6tOOD3LtAUT_fW6I-DoAr2HdaHCVrGt8Ittc3ck7aZftLWxNaAQdNfZmAUxuztywP9uHfJiJoLQLuEZVhGP-A49C5xkupXo5QyeO4GJlMmhUupM--4IOQ81vUqfVUdz_KHRWwfoVdHMoiJjUJ_xKGq9Afabm-PYz3D15dUwkoocfMj3ww12DRwl37aRna84ab4kwmTCGDqGYoZtId0BLStvSmus_OXmdBR0tLK0x6lklqGXLcMXl5N_lYxHE358' WHERE name = 'Maidenhair Fern';
-- ================================================================
