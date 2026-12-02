<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202213244 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Aligne les index et les colonnes de dates sur les métadonnées Doctrine';
    }

    public function isTransactional(): bool
    {
        return false;
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contribution RENAME INDEX idx_contrib_work TO IDX_EA351E15BB3453DB');
        $this->addSql('ALTER TABLE contribution RENAME INDEX idx_contrib_person TO IDX_EA351E157A19A357');
        $this->addSql('ALTER TABLE copy RENAME INDEX uniq_copy_barcode TO UNIQ_4DBABB8297AE0266');
        $this->addSql('ALTER TABLE copy RENAME INDEX idx_copy_edition TO IDX_4DBABB8274281A5E');
        $this->addSql('ALTER TABLE copy RENAME INDEX idx_copy_library TO IDX_4DBABB82FE2541D7');
        $this->addSql('ALTER TABLE edition RENAME INDEX uniq_edition_isbn TO UNIQ_A891181FCC1CF4E6');
        $this->addSql('ALTER TABLE edition RENAME INDEX idx_edition_work TO IDX_A891181FBB3453DB');
        $this->addSql('ALTER TABLE loan CHANGE borrowed_at borrowed_at DATETIME NOT NULL, CHANGE due_at due_at DATETIME NOT NULL, CHANGE returned_at returned_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE loan RENAME INDEX idx_loan_copy TO IDX_C5D30D03A8752772');
        $this->addSql('ALTER TABLE loan RENAME INDEX idx_loan_member TO IDX_C5D30D037597D3FE');
        $this->addSql('ALTER TABLE penalty CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE penalty RENAME INDEX idx_pen_loan TO IDX_AFE28FD8CE73868F');
        $this->addSql('ALTER TABLE penalty RENAME INDEX idx_pen_user TO IDX_AFE28FD87597D3FE');
        $this->addSql('ALTER TABLE reservation CHANGE created_at created_at DATETIME NOT NULL, CHANGE ready_until ready_until DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_resv_member TO IDX_42C849557597D3FE');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_resv_pickup TO IDX_42C84955ACBF69E9');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_resv_copy TO IDX_42C84955A8752772');
        $this->addSql('ALTER TABLE transfer CHANGE requested_at requested_at DATETIME NOT NULL, CHANGE completed_at completed_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE transfer RENAME INDEX idx_transfer_copy TO IDX_4034A3C0A8752772');
        $this->addSql('ALTER TABLE transfer RENAME INDEX idx_transfer_origin TO IDX_4034A3C056A273CC');
        $this->addSql('ALTER TABLE transfer RENAME INDEX idx_transfer_destination TO IDX_4034A3C0816C6140');
        $this->addSql('ALTER TABLE user RENAME INDEX uniq_user_email TO UNIQ_8D93D649E7927C74');
        $this->addSql('ALTER TABLE user RENAME INDEX idx_user_sub TO IDX_8D93D6499A1887DC');
        $this->addSql('ALTER TABLE user RENAME INDEX idx_user_lib TO IDX_8D93D6498FEA1027');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contribution RENAME INDEX idx_ea351e157a19a357 TO IDX_CONTRIB_PERSON');
        $this->addSql('ALTER TABLE contribution RENAME INDEX idx_ea351e15bb3453db TO IDX_CONTRIB_WORK');
        $this->addSql('ALTER TABLE copy RENAME INDEX idx_4dbabb8274281a5e TO IDX_COPY_EDITION');
        $this->addSql('ALTER TABLE copy RENAME INDEX idx_4dbabb82fe2541d7 TO IDX_COPY_LIBRARY');
        $this->addSql('ALTER TABLE copy RENAME INDEX uniq_4dbabb8297ae0266 TO UNIQ_COPY_BARCODE');
        $this->addSql('ALTER TABLE edition RENAME INDEX idx_a891181fbb3453db TO IDX_EDITION_WORK');
        $this->addSql('ALTER TABLE edition RENAME INDEX uniq_a891181fcc1cf4e6 TO UNIQ_EDITION_ISBN');
        $this->addSql('ALTER TABLE loan CHANGE borrowed_at borrowed_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE due_at due_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE returned_at returned_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE loan RENAME INDEX idx_c5d30d03a8752772 TO IDX_LOAN_COPY');
        $this->addSql('ALTER TABLE loan RENAME INDEX idx_c5d30d037597d3fe TO IDX_LOAN_MEMBER');
        $this->addSql('ALTER TABLE penalty CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE penalty RENAME INDEX idx_afe28fd8ce73868f TO IDX_PEN_LOAN');
        $this->addSql('ALTER TABLE penalty RENAME INDEX idx_afe28fd87597d3fe TO IDX_PEN_USER');
        $this->addSql('ALTER TABLE reservation CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE ready_until ready_until DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_42c84955a8752772 TO IDX_RESV_COPY');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_42c849557597d3fe TO IDX_RESV_MEMBER');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_42c84955acbf69e9 TO IDX_RESV_PICKUP');
        $this->addSql('ALTER TABLE transfer CHANGE requested_at requested_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE completed_at completed_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE transfer RENAME INDEX idx_4034a3c0a8752772 TO IDX_TRANSFER_COPY');
        $this->addSql('ALTER TABLE transfer RENAME INDEX idx_4034a3c0816c6140 TO IDX_TRANSFER_DESTINATION');
        $this->addSql('ALTER TABLE transfer RENAME INDEX idx_4034a3c056a273cc TO IDX_TRANSFER_ORIGIN');
        $this->addSql('ALTER TABLE user RENAME INDEX idx_8d93d6498fea1027 TO IDX_USER_LIB');
        $this->addSql('ALTER TABLE user RENAME INDEX idx_8d93d6499a1887dc TO IDX_USER_SUB');
        $this->addSql('ALTER TABLE user RENAME INDEX uniq_8d93d649e7927c74 TO UNIQ_USER_EMAIL');
    }
}
