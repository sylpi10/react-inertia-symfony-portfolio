<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208162126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Project : dates de publication et de modification (JSON-LD Article, sitemap)';
    }

    public function up(Schema $schema): void
    {
        // nullable le temps de remplir les projets existants, sinon ils auraient 0000-00-00
        $this->addSql('ALTER TABLE project ADD created_at DATETIME DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL');
        // publication : 1er janvier de l'année de début du champ « Année » (« 2020-2026 » → 2020),
        // corrigeable ensuite dans l'admin ; modification : aujourd'hui
        $this->addSql("UPDATE project SET created_at = IF(LEFT(date, 4) REGEXP '^[0-9]{4}$', CONCAT(LEFT(date, 4), '-01-01 00:00:00'), UTC_TIMESTAMP()), updated_at = UTC_TIMESTAMP()");
        $this->addSql('ALTER TABLE project MODIFY created_at DATETIME NOT NULL, MODIFY updated_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE project DROP created_at, DROP updated_at');
    }
}
