CREATE TABLE alunos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE disciplinas (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE matriculas (
    id SERIAL PRIMARY KEY,
    id_aluno INT NOT NULL,
    id_disciplina INT NOT NULL,
    CONSTRAINT fk_aluno FOREIGN KEY (id_aluno) REFERENCES alunos(id) ON DELETE RESTRICT,
    CONSTRAINT fk_disciplina FOREIGN KEY (id_disciplina) REFERENCES disciplinas(id) ON DELETE RESTRICT
);