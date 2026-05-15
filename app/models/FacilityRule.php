<?php
class FacilityRule extends Model {
    protected string $table = 'facility_rules';
    protected string $primaryKey = 'rule_id';

    public function addRule(int $facilityId, string $ruleText): int {
        return $this->db->insert(
            "INSERT INTO facility_rules (facility_id, rule_text) VALUES (?, ?)",
            [$facilityId, $ruleText]
        );
    }

    public function getByFacility(int $facilityId): array {
        return $this->db->fetchAll(
            "SELECT * FROM facility_rules WHERE facility_id = ? ORDER BY rule_id",
            [$facilityId]
        );
    }

    public function deleteByFacility(int $facilityId): void {
        $this->db->execute("DELETE FROM facility_rules WHERE facility_id = ?", [$facilityId]);
    }
}
