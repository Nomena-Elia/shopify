<?php

declare(strict_types=1);

namespace app\models;

class MenuRole extends BaseModel {
    public function menusByRole(int $roleId): array {
        $sql = 'SELECT m.id, m.label, m.href, m.rang, m.niveau, m.parent_id
                FROM menu m
                INNER JOIN menu_role mr ON mr.menu_id = m.id
                WHERE mr.role_id = :role_id
                ORDER BY m.niveau ASC, m.rang ASC, m.id ASC';

        return $this->query($sql, ['role_id' => $roleId])->fetchAll();
    }

    public function rolesByMenu(int $menuId): array {
        $sql = 'SELECT r.id, r.label
                FROM user_role r
                INNER JOIN menu_role mr ON mr.role_id = r.id
                WHERE mr.menu_id = :menu_id
                ORDER BY r.id ASC';

        return $this->query($sql, ['menu_id' => $menuId])->fetchAll();
    }

    public function attach(int $menuId, int $roleId): int {
        $this->query(
            'INSERT INTO menu_role (menu_id, role_id) VALUES (:menu_id, :role_id)',
            ['menu_id' => $menuId, 'role_id' => $roleId]
        );

        return $this->lastInsertId();
    }

    public function detach(int $menuId, int $roleId): bool {
        return $this->query(
            'DELETE FROM menu_role WHERE menu_id = :menu_id AND role_id = :role_id',
            ['menu_id' => $menuId, 'role_id' => $roleId]
        )->rowCount() > 0;
    }
}
