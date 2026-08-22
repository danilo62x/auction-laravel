<?php

namespace App\Support;

/**
 * Autenticação fictícia (espelha auction/react src/stores/auth.ts).
 *
 * Qualquer e-mail/senha não vazios entram. A conta sugerida na tela de login
 * é leiloeiro@martelo.com / demo123.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'leiloeiro@martelo.com';

    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,organization:string,registration:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Leiloeiro';
        $raw = trim((string) preg_replace('/[._-]/', ' ', $handle)) ?: 'Leiloeiro';
        $name = $isDemo ? 'Cláudia Bertelli' : mb_strtoupper(mb_substr($raw, 0, 1)).mb_substr($raw, 1);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Leiloeira oficial',
            'organization' => 'Martelo Leilões',
            'registration' => 'JUCESP 1.284',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Preposto',
            'organization' => '',
            'registration' => '',
        ];
    }
}
