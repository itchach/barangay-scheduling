<?php
class FacilityImage extends Model {
    protected string $table = 'facility_images';
    protected string $primaryKey = 'image_id';

    public function addImage(int $facilityId, string $imagePath): int {
        return $this->db->insert(
            "INSERT INTO facility_images (facility_id, image_path) VALUES (?, ?)",
            [$facilityId, $imagePath]
        );
    }

    public function getByFacility(int $facilityId): array {
        return $this->db->fetchAll(
            "SELECT * FROM facility_images WHERE facility_id = ? ORDER BY uploaded_at DESC",
            [$facilityId]
        );
    }

    public function deleteByFacility(int $facilityId): void {
        $this->db->execute("DELETE FROM facility_images WHERE facility_id = ?", [$facilityId]);
    }
}
