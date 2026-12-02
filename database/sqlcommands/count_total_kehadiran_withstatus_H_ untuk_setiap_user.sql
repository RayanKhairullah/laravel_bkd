SELECT u.id, u.name,
    u.role,
    COUNT(a.id) AS total_hadir
FROM users u
LEFT JOIN absensi a
    ON u.id = a.user_id
    AND a.status = 'H'
GROUP BY u.id, u.name, u.role
ORDER BY total_hadir DESC;
