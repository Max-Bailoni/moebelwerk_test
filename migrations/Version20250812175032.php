<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250812175032 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE question DROP answered_at, CHANGE answered_by answered_by_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE question ADD CONSTRAINT FK_B6F7494E2FC55A77 FOREIGN KEY (answered_by_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_B6F7494E2FC55A77 ON question (answered_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE question DROP FOREIGN KEY FK_B6F7494E2FC55A77');
        $this->addSql('DROP INDEX IDX_B6F7494E2FC55A77 ON question');
        $this->addSql('ALTER TABLE question ADD answered_at DATETIME DEFAULT NULL, CHANGE answered_by_id answered_by INT DEFAULT NULL');
    }
}
