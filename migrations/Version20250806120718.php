<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration corrigée pour éviter les conflits de contraintes
 */
final class Version20250806120718 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Migration corrigée pour les tables utilisateur et relations';
    }

    public function up(Schema $schema): void
    {
        // Désactiver temporairement les vérifications de clés étrangères
        $this->addSql('SET FOREIGN_KEY_CHECKS = 0');

        // 1. Créer d'abord la table utilisateur (sans dépendances)
        $this->addSql('CREATE TABLE utilisateur (
            id INT AUTO_INCREMENT NOT NULL,
            email VARCHAR(180) NOT NULL,
            username VARCHAR(180) NOT NULL,
            roles JSON NOT NULL,
            password VARCHAR(255) NOT NULL,
            UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email),
            UNIQUE INDEX UNIQ_1D1C63B3F85E0677 (username),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // 2. Créer les autres tables avec leurs relations
        $this->addSql('CREATE TABLE historique_connexion (
            id INT AUTO_INCREMENT NOT NULL,
            utilisateur_id INT NOT NULL,
            date_connexion DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            date_deconnexion DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            role_au_moment VARCHAR(50) DEFAULT NULL,
            INDEX IDX_C018B2D4FB88E14F (utilisateur_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE message (
            id INT AUTO_INCREMENT NOT NULL,
            auteur_id INT NOT NULL,
            contenu LONGTEXT NOT NULL,
            date_envoi DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            status VARCHAR(20) NOT NULL,
            INDEX IDX_B6BD307F60BB6FE6 (auteur_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // 3. Ajouter les contraintes après la création des tables
        $this->addSql('ALTER TABLE historique_connexion 
            ADD CONSTRAINT FK_C018B2D4FB88E14F 
            FOREIGN KEY (utilisateur_id) 
            REFERENCES utilisateur (id)');

        $this->addSql('ALTER TABLE message 
            ADD CONSTRAINT FK_B6BD307F60BB6FE6 
            FOREIGN KEY (auteur_id) 
            REFERENCES utilisateur (id)');

        // Réactiver les vérifications
        $this->addSql('SET FOREIGN_KEY_CHECKS = 1');

        // Supprimer les tables inutiles (doublons)
        $this->addSql('DROP TABLE IF EXISTS admin_user');
        $this->addSql('DROP TABLE IF EXISTS user');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('SET FOREIGN_KEY_CHECKS = 0');
        
        $this->addSql('ALTER TABLE historique_connexion DROP FOREIGN KEY FK_C018B2D4FB88E14F');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F60BB6FE6');
        
        $this->addSql('DROP TABLE historique_connexion');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE IF EXISTS messenger_messages');
        
        $this->addSql('SET FOREIGN_KEY_CHECKS = 1');
    }
}