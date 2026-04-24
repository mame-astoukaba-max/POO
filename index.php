<?php

// ============================================================
// INTERFACES
// ============================================================

interface Authentifiable {
    public function seConnecter();
}

interface Affichable {
    public function afficher();
}

// ============================================================
// PARTIE 1 : Classe de base Personne
// ============================================================

class Personne {
    private int $id;
    private string $nom;
    private string $email;

    public function __construct(int $id, string $nom, string $email) {
        $this->id    = $id;
        $this->nom   = $nom;
        $this->email = $email;
    }

    // Getters
    public function getId(): int       { return $this->id; }
    public function getNom(): string   { return $this->nom; }
    public function getEmail(): string { return $this->email; }

    // Setters
    public function setId(int $id): void          { $this->id = $id; }
    public function setNom(string $nom): void      { $this->nom = $nom; }
    public function setEmail(string $email): void  { $this->email = $email; }

    public function afficherInfos(): void {
        echo "ID: {$this->id} | Nom: {$this->nom} | Email: {$this->email}\n";
    }
}

// ============================================================
// PARTIE 2 & 5 : Classe abstraite Utilisateur
// ============================================================

abstract class Utilisateur extends Personne implements Authentifiable, Affichable {
    protected string $login;
    protected string $motDePasse;

    // PARTIE 9 : attribut statique
    private static int $nombreUtilisateurs = 0;

    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email);
        $this->login      = $login;
        $this->motDePasse = $motDePasse;
        self::$nombreUtilisateurs++; // on incrémente à chaque création
    }

    public function seConnecter(): void {
        echo "✅ {$this->login} est connecté.\n";
    }

    // Méthode statique
    public static function afficherNombre(): void {
        echo "Nombre total d'utilisateurs : " . self::$nombreUtilisateurs . "\n";
    }

    // Méthode abstraite (chaque classe fille doit l'implémenter)
    abstract public function afficherRole(): void;
}

// ============================================================
// PARTIE 3 & 4 & 10 : Classe Client
// ============================================================

class Client extends Utilisateur {
    // PARTIE 10 : constantes
    const TAUX_SIMPLE   = 0.05;
    const TAUX_PREMIUM  = 0.15;

    private string $typeClient; // "simple" ou "premium"

    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse, string $typeClient) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    // PARTIE 3 : calcul réduction
    public function calculerReduction(float $montant): float {
        $taux = ($this->typeClient === 'premium') ? self::TAUX_PREMIUM : self::TAUX_SIMPLE;
        return $montant * $taux;
    }

    // PARTIE 4 : redéfinition de afficherInfos()
    public function afficherInfos(): void {
        parent::afficherInfos(); // on appelle la méthode du parent
        echo "Type client: {$this->typeClient}\n";
    }

    // PARTIE 5 : implémentation de afficherRole()
    public function afficherRole(): void {
        echo "Rôle : Client ({$this->typeClient})\n";
    }

    // PARTIE 7 : implémentation de afficher()
    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}

// ============================================================
// PARTIE 3 : Classe Employe
// ============================================================

class Employe extends Utilisateur {
    private float $salaire;

    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse, float $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel(): float {
        return $this->salaire * 12;
    }

    public function afficherRole(): void {
        echo "Rôle : Employé\n";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire mensuel: {$this->salaire} FCFA\n";
    }
}

// ============================================================
// PARTIE 3 : Classe Administrateur
// ============================================================

class Administrateur extends Utilisateur {
    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
    }

    public function supprimerUtilisateur(string $nom): void {
        echo "🗑️ L'utilisateur '$nom' a été supprimé par l'administrateur.\n";
    }

    public function afficherRole(): void {
        echo "Rôle : Administrateur\n";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}

// ============================================================
// PARTIE 8 : Fonction polymorphisme
// ============================================================

function afficherUtilisateur(Affichable $u): void {
    $u->afficher();
}

// ============================================================
// TESTS
// ============================================================

echo "========== CRÉATION DES UTILISATEURS ==========\n";

$client = new Client(1, "Fatou Diallo", "fatou@gmail.com", "fatou123", "pass123", "premium");
$employe = new Employe(2, "Moussa Ndiaye", "moussa@gmail.com", "moussa99", "pass456", 250000);
$admin = new Administrateur(3, "Aminata Sow", "admin@gmail.com", "admin", "adminpass");

echo "\n========== AFFICHER INFOS ==========\n";
$client->afficherInfos();
echo "---\n";
$employe->afficherInfos();
echo "---\n";
$admin->afficherInfos();

echo "\n========== SE CONNECTER ==========\n";
$client->seConnecter();
$employe->seConnecter();
$admin->seConnecter();

echo "\n========== RÉDUCTION CLIENT ==========\n";
$montant = 50000;
$reduction = $client->calculerReduction($montant);
echo "Réduction pour {$montant} FCFA (client premium) : {$reduction} FCFA\n";

echo "\n========== SALAIRE ANNUEL ==========\n";
$annuel = $employe->calculerSalaireAnnuel();
echo "Salaire annuel de Moussa : {$annuel} FCFA\n";

echo "\n========== POLYMORPHISME ==========\n";
afficherUtilisateur($client);
echo "---\n";
afficherUtilisateur($employe);
echo "---\n";
afficherUtilisateur($admin);

echo "\n========== NOMBRE D'UTILISATEURS ==========\n";
Utilisateur::afficherNombre();

echo "\n========== SUPPRIMER UTILISATEUR ==========\n";
$admin->supprimerUtilisateur("Fatou Diallo");