SELECT u.id, u.name, u.role
FROM users u
WHERE NOT EXISTS (
    SELECT 1
    FROM absensi a
    WHERE a.user_id = u.id
      AND a.status = 'H'
);
