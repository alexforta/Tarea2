<?php

declare(strict_types=1);

class PartidaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $juego): array
    {
        // TODO: SELECT id, alias_jugador, juego y puntos.
        $ranking = $this->pdo->query(
            'SELECT id, alias_jugador, juego, puntos FROM partida'
        )->fetchAll();
        // Filtro opcional por $juego; ordenar puntos DESC, id DESC; LIMIT 10.
        return $ranking;
    }

    public function guardar(string $alias, string $juego, int $puntos): void
    {
        // TODO: INSERT preparado; utilizar :alias, :juego y :puntos.
        $stmt = $this->pdo->prepare(
            'INSERT INTO partida (alias_jugador, juego, puntos) VALUES (:alias, :juego, :puntos)'
        );
        $stmt->execute([
            ':alias'  => $alias,
            ':juego'  => $juego,
            ':puntos' => $puntos,
        ]);
    }
}
