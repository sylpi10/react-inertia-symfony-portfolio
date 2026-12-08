<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261208164114 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Schéma complet (regroupe les migrations jusqu’au 8 décembre 2026)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE contact (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, name VARCHAR(255) NOT NULL, date DATE NOT NULL, project_type VARCHAR(20) DEFAULT NULL, budget VARCHAR(20) DEFAULT NULL, deadline VARCHAR(20) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE experience (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(100) NOT NULL, organization VARCHAR(100) NOT NULL, period VARCHAR(50) NOT NULL, description LONGTEXT DEFAULT NULL, client_description LONGTEXT DEFAULT NULL, technos VARCHAR(255) DEFAULT NULL, position INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE experience_project (experience_id INT NOT NULL, project_id INT NOT NULL, INDEX IDX_6A983B7C46E90E27 (experience_id), INDEX IDX_6A983B7C166D1F9C (project_id), PRIMARY KEY (experience_id, project_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE offer (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, position INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE offer_project (offer_id INT NOT NULL, project_id INT NOT NULL, INDEX IDX_8EBB16E753C674EE (offer_id), INDEX IDX_8EBB16E7166D1F9C (project_id), PRIMARY KEY (offer_id, project_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE project (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, slug VARCHAR(100) NOT NULL, date VARCHAR(255) NOT NULL, technos VARCHAR(255) NOT NULL, weblink VARCHAR(255) DEFAULT NULL, githublink VARCHAR(255) DEFAULT NULL, detail_pic VARCHAR(255) NOT NULL, background VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, client_description LONGTEXT DEFAULT NULL, client_seo_title VARCHAR(70) DEFAULT NULL, detail_pic_mobile VARCHAR(50) DEFAULT NULL, position INT NOT NULL, team_position INT NOT NULL, review_policy VARCHAR(10) DEFAULT \'single\' NOT NULL, mini_description LONGTEXT DEFAULT NULL, mini_client_description LONGTEXT DEFAULT NULL, pagespeed_capture VARCHAR(100) DEFAULT NULL, perf_text LONGTEXT DEFAULT NULL, audit_made TINYINT NOT NULL, last_audit_date DATE DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_2FB3D0EE989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE review (id INT AUTO_INCREMENT NOT NULL, author VARCHAR(100) NOT NULL, author_role VARCHAR(100) DEFAULT NULL, text LONGTEXT NOT NULL, created_at DATETIME NOT NULL, validated TINYINT DEFAULT 0 NOT NULL, consented_at DATETIME DEFAULT NULL, google_rating SMALLINT DEFAULT NULL, google_review_url VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE review_project (review_id INT NOT NULL, project_id INT NOT NULL, INDEX IDX_B45D64193E2E969B (review_id), INDEX IDX_B45D6419166D1F9C (project_id), PRIMARY KEY (review_id, project_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE experience_project ADD CONSTRAINT FK_6A983B7C46E90E27 FOREIGN KEY (experience_id) REFERENCES experience (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE experience_project ADD CONSTRAINT FK_6A983B7C166D1F9C FOREIGN KEY (project_id) REFERENCES project (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE offer_project ADD CONSTRAINT FK_8EBB16E753C674EE FOREIGN KEY (offer_id) REFERENCES offer (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE offer_project ADD CONSTRAINT FK_8EBB16E7166D1F9C FOREIGN KEY (project_id) REFERENCES project (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE review_project ADD CONSTRAINT FK_B45D64193E2E969B FOREIGN KEY (review_id) REFERENCES review (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE review_project ADD CONSTRAINT FK_B45D6419166D1F9C FOREIGN KEY (project_id) REFERENCES project (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE experience_project DROP FOREIGN KEY FK_6A983B7C46E90E27');
        $this->addSql('ALTER TABLE experience_project DROP FOREIGN KEY FK_6A983B7C166D1F9C');
        $this->addSql('ALTER TABLE offer_project DROP FOREIGN KEY FK_8EBB16E753C674EE');
        $this->addSql('ALTER TABLE offer_project DROP FOREIGN KEY FK_8EBB16E7166D1F9C');
        $this->addSql('ALTER TABLE review_project DROP FOREIGN KEY FK_B45D64193E2E969B');
        $this->addSql('ALTER TABLE review_project DROP FOREIGN KEY FK_B45D6419166D1F9C');
        $this->addSql('DROP TABLE contact');
        $this->addSql('DROP TABLE experience');
        $this->addSql('DROP TABLE experience_project');
        $this->addSql('DROP TABLE offer');
        $this->addSql('DROP TABLE offer_project');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE review');
        $this->addSql('DROP TABLE review_project');
    }
}
