-- Select the database first
USE shoesify;

-- Update prices based on product groups and types
UPDATE products SET price = 
    CASE 
        -- Premium Men's Formal Shoes
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Oxford Wingtip Life', 'Derby Longwing')
        ) THEN 229.99

        -- Mid-range Men's Formal Shoes
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Oxford Captoe Life', 'Oxford Blucher')
        ) THEN 189.99

        -- Men's Boots
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Chelsea Boots', 'Chukka Captoe')
        ) THEN 199.99

        -- Men's Casual/Loafers
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Loafers Penny', 'Loafers Slippers Life')
        ) THEN 159.99

        -- Women's Premium Boots
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Veronica Bootie', 'Terri Zip Ankle Bootie')
        ) THEN 189.99

        -- Women's Oxford/Formal
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Elyssa Oxford', 'Kelly Cvo Oxford')
        ) THEN 169.99

        -- Women's Casual/Comfort
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Ray Mule', 'Terri Penny')
        ) THEN 149.99

        -- Women's Flats/Basic
        WHEN product_group_id IN (
            SELECT id FROM product_groups 
            WHERE name IN ('Sienna Ballet', 'Billy Short')
        ) THEN 129.99

        -- Default price if none of the above
        ELSE 159.99
    END;

-- Add a small premium for special colors
UPDATE products 
SET price = price + 10 
WHERE color IN ('Wine Red', 'Silver');

-- Verify the update worked
SELECT 
    pg.name as product_group,
    p.product_name,
    p.color,
    p.gender,
    p.price
FROM products p
JOIN product_groups pg ON p.product_group_id = pg.id
ORDER BY p.gender, pg.name, p.color;