import http from 'k6/http';
import { check, sleep } from 'k6';

// Configurações do teste
export const options = {
    stages: [
        { duration: '5s', target: 10 }, // Sobe para 10 usuários virtuais em 5 segundos
        { duration: '15s', target: 100 }, // Aumenta para 100 usuários em 15 segundos
        { duration: '30s', target: 100 },  // Mantém o pico por 5 segundos
        { duration: '5s', target: 0 },   // Desce para 0 no final
    ],
    thresholds: {
        http_req_duration: ['p(95)<500'], // 95% das requisições devem ser mais rápidas que 500ms
        http_req_failed: ['rate<0.01'],   // Menos de 1% de taxa de erro permitida
    },
};

// Dados dinâmicos para simular vários clientes diferentes
export default function () {
    // const url = __ENV.API_URL || 'http://app:8000/api/checkout';
    const url = 'http://app:8000/api/checkout-event';

    // Geramos um email aleatório (ex: user_12345@test.com)
    const randomEmail = `user_${Math.floor(Math.random() * 100000)}@test.com`;

    // Pegamos produtos aleatórios entre os IDs 1 e 1000 que você já semeou no banco
    const randomProductId1 = Math.floor(Math.random() * 1000) + 1;
    const randomProductId2 = Math.floor(Math.random() * 1000) + 1;

    const payload = JSON.stringify({
        email: randomEmail,
        items: [
            { product_id: randomProductId1, quantity: 1 },
            { product_id: randomProductId2, quantity: 2 }
        ]
    });

    const params = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    };

    // Dispara o POST
    const res = http.post(url, payload, params);

    // Valida se o status da resposta é 201 (Created)
    check(res, {
        'status is 201': (r) => r.status === 201,
        'transaction is completed': (r) => r.json('status') === 'success',
    });

    // Pausa muito breve entre as requisições de um mesmo usuário para não estrangular a rede local
    sleep(0.1);
}
