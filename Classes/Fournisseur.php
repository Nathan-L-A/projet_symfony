<?php

namespace Classes;


class Fournisseur
{
    private string $nomEtablissement;
    private string $ville;

    public function __construct(string $nomEtablissement, string $ville)
    {
        $this->nomEtablissement = $nomEtablissement;
        $this->ville = $ville;
    }

    public function getNomEtablissement(): string
    {
        return $this->nomEtablissement;
    }

    public function setNomEtablissement(string $nomEtablissement): void
    {
        $this->nomEtablissement = $nomEtablissement;
    }

    public function getVille(): string
    {
        return $this->ville;
    }

    public function setVille(string $ville): void
    {
        $this->ville = $ville;
    }
}