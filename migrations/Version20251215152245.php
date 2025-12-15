<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251215152245 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE approvisionnement (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(255) NOT NULL, date DATETIME NOT NULL, montant_total NUMERIC(10, 2) NOT NULL, statut VARCHAR(50) NOT NULL, fournisseur_id INT NOT NULL, INDEX IDX_516C3FAA670C757F (fournisseur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE approvisionnement_article (approvisionnement_id INT NOT NULL, article_id INT NOT NULL, INDEX IDX_6991E8BEAE741A98 (approvisionnement_id), INDEX IDX_6991E8BE7294869C (article_id), PRIMARY KEY (approvisionnement_id, article_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE article (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, prix NUMERIC(10, 2) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE fournisseur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, adresse VARCHAR(255) NOT NULL, telephone VARCHAR(20) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE approvisionnement ADD CONSTRAINT FK_516C3FAA670C757F FOREIGN KEY (fournisseur_id) REFERENCES fournisseur (id)');
        $this->addSql('ALTER TABLE approvisionnement_article ADD CONSTRAINT FK_6991E8BEAE741A98 FOREIGN KEY (approvisionnement_id) REFERENCES approvisionnement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE approvisionnement_article ADD CONSTRAINT FK_6991E8BE7294869C FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE approvisionnement DROP FOREIGN KEY FK_516C3FAA670C757F');
        $this->addSql('ALTER TABLE approvisionnement_article DROP FOREIGN KEY FK_6991E8BEAE741A98');
        $this->addSql('ALTER TABLE approvisionnement_article DROP FOREIGN KEY FK_6991E8BE7294869C');
        $this->addSql('DROP TABLE approvisionnement');
        $this->addSql('DROP TABLE approvisionnement_article');
        $this->addSql('DROP TABLE article');
        $this->addSql('DROP TABLE fournisseur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
