-- Bảng tin nhắn trong ticket (thread chat: user và support trả lời qua lại đến khi đóng)

CREATE TABLE IF NOT EXISTS ticket_messages (
  id INT NOT NULL AUTO_INCREMENT,
  ticket_id INT NOT NULL,
  is_support TINYINT NOT NULL DEFAULT 0 COMMENT '0=user, 1=support',
  sender_id INT NOT NULL COMMENT 'user_id người gửi',
  body TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ticket_id (ticket_id),
  KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migrate dữ liệu cũ: tin đầu từ user = tickets.message, tin support = reply_message
INSERT INTO ticket_messages (ticket_id, is_support, sender_id, body, created_at)
SELECT t.id, 0, t.user_id, t.message, t.created_at
FROM tickets t
WHERE NOT EXISTS (SELECT 1 FROM ticket_messages m WHERE m.ticket_id = t.id);

INSERT INTO ticket_messages (ticket_id, is_support, sender_id, body, created_at)
SELECT t.id, 1, t.support_id, t.reply_message, t.replied_at
FROM tickets t
WHERE t.reply_message IS NOT NULL AND t.replied_at IS NOT NULL AND t.support_id IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM ticket_messages m WHERE m.ticket_id = t.id AND m.is_support = 1);
