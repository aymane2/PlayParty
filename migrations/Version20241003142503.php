<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241003142503 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Migration to update roles to JSON format and adjust other fields.';
    }

    public function up(Schema $schema): void
    {
        // Step 1: Clear or reformat old 'roles' data if necessary
        $this->addSql('UPDATE user SET roles = \'["ROLE_USER"]\' WHERE roles IS NULL OR roles = \'\'');

        // Step 2: Alter the roles field to use JSON type
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL');

        // Step 3: Handle the other changes
        $this->addSql('ALTER TABLE salle CHANGE photos photos JSON NOT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // Rollback: If needed, convert roles back to array serialization format
        $this->addSql('ALTER TABLE user CHANGE roles roles LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('ALTER TABLE salle CHANGE photos photos LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\'');
    }
}
