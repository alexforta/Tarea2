<?php

declare(strict_types=1);

class ResenaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarVideojuegos(): array
    {
        // TODO: SELECT id, titulo, plataforma; ORDER BY titulo ASC.
        $videojuegos = $this->pdo->query('SELECT id, titulo, plataforma FROM videojuego ORDER BY titulo ASC')->fetchAll();
        return $videojuegos;
    }

    public function listarResenas(?string $plataforma): array
    {
        // TODO: INNER JOIN resena/videojuego; ORDER BY resena.id DESC.
        // Si hay filtro, WHERE videojuego.plataforma = ? y execute([$plataforma]).
        $resenasMostrar = [];
        if ($plataforma === 'todas') {
            $resenasMostrar = $this->pdo->query(
                'SELECT r.id, r.autor, r.nota, r.comentario, v.titulo, v.plataforma FROM resena r INNER JOIN videojuego v ON r.videojuego_id = v.id ORDER BY r.id DESC'
            )->fetchAll();
        }else{
            $resenas = $this->pdo->prepare(
                "SELECT r.id, r.autor, r.nota, r.comentario, v.titulo, v.plataforma FROM resena r INNER JOIN videojuego v ON r.videojuego_id = v.id  WHERE v.plataforma = ? ORDER BY r.id DESC"
            );
            $resenas->execute([$plataforma]);
            $resenasMostrar = $resenas->fetchAll();
        }
        return $resenasMostrar;
    }

    public function guardar(int $videojuegoId, string $autor, int $nota, string $comentario): bool
    {
        // TODO: SELECT para comprobar que existe el videojuego.
        // Si no existe, return false; si existe, INSERT preparado y return true.


        $videojuego = $this->pdo->prepare('SELECT id  FROM videojuego WHERE id = ?');
        $videojuego->execute([(int) $videojuegoId]);
        $videojuegoEncontrado = $videojuego->fetch();
        if ($videojuegoEncontrado != null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO resena (videojuego_Id, autor, nota, comentario) VALUES (:videojuegoId, :autor, :nota, :comentario)'
            );
            $stmt->execute([
                ':videojuegoId'  => $videojuegoId,
                ':autor'  => $autor,
                ':nota' => $nota,
                ':comentario' => $comentario,
            ]);
            return true;
        }

        return false;
    }
}
