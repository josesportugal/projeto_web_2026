

-- EQUORA – CONSULTAS ÚTEIS PARA O CENTRO HÍPICO

PRAGMA foreign_keys = ON;


-- 1. Todas as reservas, com o nome do cliente, do campo e do cavalo
SELECT r.id, r.data, r.hora, cl.nome AS cliente,
       CASE r.aula WHEN 1 THEN 'Sim' ELSE 'Não' END AS aula,
       ca.nome AS campo, cv.nome AS cavalo, r.total
FROM reservas r
JOIN clientes cl     ON cl.id = r.cliente_id
LEFT JOIN campos ca  ON ca.id = r.campo_id
LEFT JOIN cavalos cv ON cv.id = r.cavalo_id
ORDER BY r.data, r.hora, r.id;


-- 2. O material de cada reserva
SELECT r.id AS reserva, GROUP_CONCAT(e.nome, ', ') AS material
FROM reservas r
JOIN reserva_equipamento re ON re.reserva_id = r.id
JOIN equipamento e          ON e.id = re.equipamento_id
GROUP BY r.id;


-- 3. Cavalos livres no dia 15/12/2026 às 10:00
SELECT nome, nivel, preco_hora
FROM cavalos
WHERE id NOT IN (SELECT cavalo_id FROM reservas
                 WHERE data = '2026-12-15' AND hora = '10:00' AND cavalo_id IS NOT NULL);


-- 4. Cavalos para iniciantes até 20 € por hora
SELECT nome, raca, preco_hora
FROM cavalos
WHERE nivel = 'Iniciante' AND preco_hora <= 20
ORDER BY preco_hora;


-- 5. Quantas vezes cada cavalo foi reservado
SELECT cv.nome, COUNT(r.id) AS reservas
FROM cavalos cv
LEFT JOIN reservas r ON r.cavalo_id = cv.id
GROUP BY cv.id
ORDER BY reservas DESC, cv.nome;


-- 6. Faturação por mês
SELECT strftime('%Y-%m', data) AS mes, COUNT(*) AS reservas, SUM(total) AS faturacao
FROM reservas
GROUP BY mes;


-- 7. Material ainda disponível no dia 15/12/2026
SELECT e.nome, e.stock,
       e.stock - COUNT(r.id) AS disponivel
FROM equipamento e
LEFT JOIN reserva_equipamento re ON re.equipamento_id = e.id
LEFT JOIN reservas r             ON r.id = re.reserva_id AND r.data = '2026-12-15'
GROUP BY e.id;


-- 8. Reservas de um cliente
SELECT r.data, r.hora, r.total
FROM reservas r
JOIN clientes cl ON cl.id = r.cliente_id
WHERE cl.email = 'ana.ferreira@exemplo.pt';


-- 9. Mudar um preço
-- UPDATE campos SET preco_hora = 19 WHERE nome = 'Picadeiro Coberto';


-- 10. Mensagens recebidas pelo formulário de contactos
SELECT enviada_em, nome, email, assunto, mensagem
FROM mensagens
ORDER BY enviada_em DESC;


-- 11. Mensagens por responder
SELECT enviada_em, nome, email, assunto
FROM mensagens
WHERE resposta IS NULL
ORDER BY enviada_em;


-- 12. Reservas pendentes (por confirmar)
SELECT r.id, r.data, r.hora, cl.nome AS cliente, cl.telefone
FROM reservas r
JOIN clientes cl ON cl.id = r.cliente_id
WHERE r.estado = 'Pendente'
ORDER BY r.data, r.hora;
