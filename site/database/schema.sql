-- PJ Higienização: única tabela opcional (formulário de contato). Sem banco, as mensagens vão para storage/contato/mensagens.jsonl.

CREATE TABLE IF NOT EXISTS contact_messages (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(120)  NOT NULL,
  email       VARCHAR(160)  NULL,
  telefone    VARCHAR(40)   NULL,
  assunto     VARCHAR(60)   NOT NULL,
  mensagem    TEXT          NOT NULL,
  consentiu   TINYINT(1)    NOT NULL DEFAULT 1,
  ip_hash     CHAR(64)      NULL,
  user_agent  VARCHAR(255)  NULL,
  lida        TINYINT(1)    NOT NULL DEFAULT 0,
  created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created (created_at),
  INDEX idx_lida (lida)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
