<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250727192214 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE discount ADD starts_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD is_active TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE flag DROP FOREIGN KEY FK_D1F4EB9AE714529A');
        $this->addSql('ALTER TABLE flag DROP FOREIGN KEY FK_D1F4EB9A9D86650F');
        $this->addSql('DROP INDEX IDX_D1F4EB9A9D86650F ON flag');
        $this->addSql('DROP INDEX IDX_D1F4EB9AE714529A ON flag');
        $this->addSql('ALTER TABLE flag CHANGE user_id user_id_id INT DEFAULT NULL, CHANGE flag_type_id flag_type_id_id INT NOT NULL');
        $this->addSql('ALTER TABLE flag ADD CONSTRAINT FK_D1F4EB9AE714529A FOREIGN KEY (flag_type_id_id) REFERENCES flag_type (id)');
        $this->addSql('ALTER TABLE flag ADD CONSTRAINT FK_D1F4EB9A9D86650F FOREIGN KEY (user_id_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_D1F4EB9A9D86650F ON flag (user_id_id)');
        $this->addSql('CREATE INDEX IDX_D1F4EB9AE714529A ON flag (flag_type_id_id)');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307FDE18E50B');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F9D86650F');
        $this->addSql('DROP INDEX IDX_B6BD307F9D86650F ON message');
        $this->addSql('DROP INDEX IDX_B6BD307FDE18E50B ON message');
        $this->addSql('ALTER TABLE message CHANGE user_id user_id_id INT NOT NULL, CHANGE product_id product_id_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307FDE18E50B FOREIGN KEY (product_id_id) REFERENCES product (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F9D86650F FOREIGN KEY (user_id_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_B6BD307F9D86650F ON message (user_id_id)');
        $this->addSql('CREATE INDEX IDX_B6BD307FDE18E50B ON message (product_id_id)');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C6DE18E50B');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C69D86650F');
        $this->addSql('DROP INDEX IDX_794381C69D86650F ON review');
        $this->addSql('DROP INDEX IDX_794381C6DE18E50B ON review');
        $this->addSql('ALTER TABLE review ADD user_id_id INT NOT NULL, ADD product_id_id INT NOT NULL, DROP user_id, DROP product_id');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6DE18E50B FOREIGN KEY (product_id_id) REFERENCES product (id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C69D86650F FOREIGN KEY (user_id_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_794381C69D86650F ON review (user_id_id)');
        $this->addSql('CREATE INDEX IDX_794381C6DE18E50B ON review (product_id_id)');
        $this->addSql('ALTER TABLE user CHANGE image image VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE discount DROP starts_at, DROP is_active');
        $this->addSql('ALTER TABLE flag DROP FOREIGN KEY FK_D1F4EB9A9D86650F');
        $this->addSql('ALTER TABLE flag DROP FOREIGN KEY FK_D1F4EB9AE714529A');
        $this->addSql('DROP INDEX IDX_D1F4EB9A9D86650F ON flag');
        $this->addSql('DROP INDEX IDX_D1F4EB9AE714529A ON flag');
        $this->addSql('ALTER TABLE flag CHANGE user_id_id user_id INT DEFAULT NULL, CHANGE flag_type_id_id flag_type_id INT NOT NULL');
        $this->addSql('ALTER TABLE flag ADD CONSTRAINT FK_D1F4EB9A9D86650F FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE flag ADD CONSTRAINT FK_D1F4EB9AE714529A FOREIGN KEY (flag_type_id) REFERENCES flag_type (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_D1F4EB9A9D86650F ON flag (user_id)');
        $this->addSql('CREATE INDEX IDX_D1F4EB9AE714529A ON flag (flag_type_id)');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F9D86650F');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307FDE18E50B');
        $this->addSql('DROP INDEX IDX_B6BD307F9D86650F ON message');
        $this->addSql('DROP INDEX IDX_B6BD307FDE18E50B ON message');
        $this->addSql('ALTER TABLE message CHANGE user_id_id user_id INT NOT NULL, CHANGE product_id_id product_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F9D86650F FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307FDE18E50B FOREIGN KEY (product_id) REFERENCES product (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B6BD307F9D86650F ON message (user_id)');
        $this->addSql('CREATE INDEX IDX_B6BD307FDE18E50B ON message (product_id)');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C69D86650F');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C6DE18E50B');
        $this->addSql('DROP INDEX IDX_794381C69D86650F ON review');
        $this->addSql('DROP INDEX IDX_794381C6DE18E50B ON review');
        $this->addSql('ALTER TABLE review ADD user_id INT NOT NULL, ADD product_id INT NOT NULL, DROP user_id_id, DROP product_id_id');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C69D86650F FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C6DE18E50B FOREIGN KEY (product_id) REFERENCES product (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_794381C69D86650F ON review (user_id)');
        $this->addSql('CREATE INDEX IDX_794381C6DE18E50B ON review (product_id)');
        $this->addSql('ALTER TABLE user CHANGE image image VARCHAR(255) DEFAULT NULL');
    }
}
