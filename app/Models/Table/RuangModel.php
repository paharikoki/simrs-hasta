<?php

namespace App\Models\Table;

use CodeIgniter\Model;



class RuangModel extends Model
{
    protected $table = 'm_ruang';
    protected $primaryKey = 'ID';
    protected $allowedFields = [];

    public function __construct()
    {
        parent::__construct();
        $this->initializeAllowedFields();
    }

    private function initializeAllowedFields()
    {
        $fieldData = $this->db->getFieldData($this->table);
        foreach ($fieldData as $field) {
            $this->allowedFields[] = $field->name;
        }
    }

    /**
     * Get all rooms with their bed data
     * Format: [{ name, class, totalBeds, availableBeds, classes: [{name, beds, available}] }]
     */
    public function getRoomsWithBeds()
    {
        // Get all rooms
        $rooms = $this->select('ID, NAMA as name, KETERANGAN as class')
                     ->where('STATUSID', 1)
                     ->where('IS_KAPASITAS', 1)
                     ->orderBy('NAMA', 'ASC')
                     ->findAll();

        if (empty($rooms)) {
            return [];
        }

        $result = [];
        foreach ($rooms as $room) {
            // Get beds for this room
            $beds = $this->db->table('m_ruang_tempat_tidur')
                            ->select('NOTT as bed_number, STATUSID as available')
                            ->where('IDXRUANG', $room['ID'])
                            
                            ->where('STATUSID', 1)
                            ->orderBy('NOTT', 'ASC')
                            ->get()
                            ->getResultArray();

            $totalBeds = count($beds);
            $availableBeds = 0;
            $bedNumbers = [];
            $bedAvailability = [];

            foreach ($beds as $bed) {
                $bedNumbers[] = $bed['bed_number'];
                $mranap = new \App\Models\Mranap();
                $hasilseleksi=$mranap->cek_isi_nott( $room['ID'],$bed['bed_number']);
                $isAvailable=($hasilseleksi->getNumRows()>0) ? 0 : 1; 
                //$isAvailable = (int)$bed['available'] === 1 ? 1 : 0;
                $bedAvailability[] = $isAvailable;
                if ($isAvailable === 1) {
                    $availableBeds++;
                }
            }

            $result[] = [
                'id' => $room['ID'],
                'name' => $room['name'],
                'class' => $room['class'] ?? 'Umum',
                'totalBeds' => $totalBeds,
                'availableBeds' => $availableBeds,
                'classes' => [
                    [
                        'name' => $room['class'] ?? 'Umum',
                        'beds' => $bedNumbers,
                        'available' => $bedAvailability
                    ]
                ]
            ];
        }

        return $result;
    }

    /**
     * Get single room with beds data
     */
    public function getRoomWithBeds($roomId)
    {
        $room = $this->select('ID, NAMA as name, KETERANGAN as class')
                    ->where('ID', $roomId)
                    ->where('STATUSID', 1)
                    ->where('IS_KAPASITAS', 1)
                    ->first();

        if (empty($room)) {
            return null;
        }

        $beds = $this->db->table('m_ruang_tempat_tidur')
                        ->select('NOTT as bed_number, STATUSID as available')
                        ->where('IDXRUANG', $room['ID'])
                        ->where('STATUSID', 1)
                        ->orderBy('NOTT', 'ASC')
                        ->get()
                        ->getResultArray();

        $totalBeds = count($beds);
        $availableBeds = 0;
        $bedNumbers = [];
        $bedAvailability = [];

        foreach ($beds as $bed) {
            $bedNumbers[] = $bed['bed_number'];
            $mranap = new \App\Models\Mranap();
            $hasilseleksi=$mranap->cek_isi_nott( $room['ID'],$bed['bed_number']);
            $isAvailable=($hasilseleksi->getNumRows()>0) ? 0 : 1; 
            //$isAvailable = (int)$bed['available'] === 1 ? 1 : 0;
            $bedAvailability[] = $isAvailable;
            if ($isAvailable === 1) {
                $availableBeds++;
            }
        }

        return [
            'id' => $room['ID'],
            'name' => $room['name'],
            'class' => $room['class'] ?? 'Umum',
            'totalBeds' => $totalBeds,
            'availableBeds' => $availableBeds,
            'classes' => [
                [
                    'name' => $room['class'] ?? 'Umum',
                    'beds' => $bedNumbers,
                    'available' => $bedAvailability
                ]
            ]
        ];
    }
}