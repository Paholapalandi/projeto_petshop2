<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

require "config.php";

$rota = $_GET["rota"] ?? "teste";

function teste() {
    echo json_encode(["mensagem" => "Back-end respondendo"]);
}


// ====================
// ANIMAIS
// ====================

function listarAnimais($con) {
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarPorEspecie($con) {
    $especie = $_GET["especie"] ?? "";

    $stmt = $con->prepare(
        "SELECT * FROM Animais WHERE especie = ?"
    );

    $stmt->execute([$especie]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarPorRaca($con) {
    $raca = $_GET["raca"] ?? "";

    $stmt = $con->prepare(
        "SELECT * FROM Animais WHERE raca = ?"
    );

    $stmt->execute([$raca]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function idadeMedia($con) {
    $stmt = $con->query(
        "SELECT AVG(idade) AS idade_media FROM Animais"
    );

    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}


// ====================
// SERVICOS
// ====================

function listarServicos($con) {
    $stmt = $con->query("SELECT * FROM Servicos");

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
}


function listarServicosPorCategoria($con) {

    $categoria = $_GET["categoria"] ?? "";

    $stmt = $con->prepare(
        "SELECT * FROM Servicos WHERE categoria = ?"
    );

    $stmt->execute([$categoria]);

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
}


function mediaPrecoServicos($con) {

    $stmt = $con->query(
        "SELECT AVG(preco) AS media_preco FROM Servicos"
    );

    echo json_encode(
        $stmt->fetch(PDO::FETCH_ASSOC)
    );
}


function servicoMaisCaro($con) {

    $stmt = $con->query(
        "SELECT * FROM Servicos
         ORDER BY preco DESC
         LIMIT 1"
    );

    echo json_encode(
        $stmt->fetch(PDO::FETCH_ASSOC)
    );
}


// ====================
// ROTAS
// ====================

switch ($rota) {

    case "animais":
        listarAnimais($con);
        break;

    case "animais/especie":
        listarPorEspecie($con);
        break;

    case "animais/raca":
        listarPorRaca($con);
        break;

    case "animais/idade-media":
        idadeMedia($con);
        break;


    case "servicos":
        listarServicos($con);
        break;

    case "servicos/categoria":
        listarServicosPorCategoria($con);
        break;

    case "servicos/media-preco":
        mediaPrecoServicos($con);
        break;

    case "servicos/mais-caro":
        servicoMaisCaro($con);
        break;


    default:
        teste();
        break;
}