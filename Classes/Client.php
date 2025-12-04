<?php

namespace Classes;


class Client
{
    private string $nom;
    private array $fournisseurs = [];

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function __toString(): string
    {
        return $this->nom;
    }

    // Ajoute un fournisseur à la liste du client
    public function addFournisseur(Fournisseur $fournisseur): void
    {
        $this->fournisseurs[] = $fournisseur;
    }

    // Retourne une fiche texte du client et de ses fournisseurs
    public function fiche(): string
    {
        $lines = [];
        $lines[] = "Client : " . $this->nom;
        if (count($this->fournisseurs) === 0) {
            $lines[] = "Aucun fournisseur.";
        } else {
            $lines[] = "Fournisseurs :";
            foreach ($this->fournisseurs as $f) {
                $nomE = method_exists($f, 'getNomEtablissement') ? $f->getNomEtablissement() : (string)$f;
                $ville = method_exists($f, 'getVille') ? $f->getVille() : '';
                $lines[] = " - " . $nomE . ($ville !== '' ? " (" . $ville . ")" : "");
            }
        }

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}