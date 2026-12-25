DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS users;


CREATE TABLE users(
    id       CHAR(36)     NOT NULL,
    name     VARCHAR(150) NOT NULL,
    email    VARCHAR(150) NOT NULL,
    type     VARCHAR(100) NOT NULL,
    password TEXT         NOT NULL,

    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_user_id PRIMARY KEY(id),
    CONSTRAINT type_allowed CHECK (type IN ('PF', 'PJ'))
);

CREATE TABLE documents(
    id        CHAR(36)      NOT NULL,
    user_id   CHAR(36)      NOT NULL,
    type      VARCHAR(100)  NOT NULL,
    value     VARCHAR(100)  NOT NULL,

    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_document_id PRIMARY KEY(id),
    CONSTRAINT fk_documents_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

    CONSTRAINT unique_value UNIQUE(type, value),
    CONSTRAINT type_allowed CHECK (type IN ('CPF', 'CNPJ'))
);


CREATE TABLE accounts(
    id          CHAR(36)  NOT NULL,
    user_id     CHAR(36)  NOT NULL,
    balance     INT       NOT NULL DEFAULT 0,

    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_account_id PRIMARY KEY(id),
    CONSTRAINT fk_account_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    CONSTRAINT chk_accounts_balance_non_negative CHECK (balance >= 0)
);


CREATE TABLE transactions(
    id  CHAR(36) NOT NULL,

    from_account    CHAR(36)  NOT NULL,
    to_account      CHAR(36)  NOT NULL,
    owner           CHAR(36)  NOT NULL,
    value           INT       NOT NULL DEFAULT 0,
    
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_transaction_id  PRIMARY KEY(id),

    CONSTRAINT fk_from_account_id FOREIGN KEY (from_account) REFERENCES accounts(id) ON DELETE RESTRICT,
    CONSTRAINT fk_to_account_id   FOREIGN KEY (to_account)   REFERENCES accounts(id) ON DELETE RESTRICT,
    CONSTRAINT fk_owner_id        FOREIGN KEY (owner)        REFERENCES users(id)    ON DELETE RESTRICT,

    CONSTRAINT chk_transactions_positive_value    CHECK (value > 0),
    CONSTRAINT chk_transactions_distinct_accounts CHECK (from_account <> to_account)
);

