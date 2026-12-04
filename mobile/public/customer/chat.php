<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');

$conversations = [];
$databaseError = '';
$previewByService = [
    'Servis AC dan perbaikan rumah' => 'AC sudah selesai diperiksa. Terima kasih sudah menunggu, Kak.',
    'Pengecatan dan perbaikan dinding' => 'Warna dan bagian dinding yang perlu diperbaiki sudah saya catat.',
    'Pembersihan rumah rutin' => 'Pembersihan sudah selesai. Silakan dicek kembali, Kak.',
    'Cuci sofa dan karpet' => 'Sofa sudah dibersihkan. Mohon tunggu sampai kering sebelum digunakan.',
    'Perbaikan komputer dan laptop' => 'Laptop sudah selesai diperiksa. Saya kirim ringkasan hasilnya.',
    'Instalasi jaringan Wi-Fi rumah' => 'Jaringan Wi-Fi sudah terpasang dan berhasil diuji.',
    'Servis motor berkala' => 'Servis motor sudah selesai. Kendaraan siap digunakan kembali.',
    'Perawatan kendaraan ringan' => 'Saya sedang menuju lokasi untuk memeriksa kendaraan, Kak.',
    'Dekorasi acara keluarga' => 'Referensi dekorasi sudah saya terima. Kita lanjutkan sesuai jadwal.',
    'Dokumentasi dan hiburan acara' => 'Baik, kebutuhan dokumentasi dan hiburan sudah saya catat.',
];

if ($pdo instanceof PDO) {
    $customerId = (int) (current_user()['id'] ?? 0);
    $conversationQuery = $pdo->prepare(
        'SELECT provider.id AS provider_id,
                COALESCE(NULLIF(provider.business_name, \'\'), provider.name) AS provider_name,
                provider.email AS provider_email, provider.location,
                service.title AS service_title, order_record.status,
                order_record.created_at
         FROM orders AS order_record
         JOIN users AS provider ON provider.id = order_record.provider_id
         JOIN services AS service ON service.id = order_record.service_id
         WHERE order_record.customer_id = ?
           AND order_record.id = (
               SELECT latest_order.id
               FROM orders AS latest_order
               WHERE latest_order.customer_id = order_record.customer_id
                 AND latest_order.provider_id = order_record.provider_id
               ORDER BY latest_order.created_at DESC, latest_order.id DESC
               LIMIT 1
           )
         ORDER BY order_record.created_at DESC, order_record.id DESC
         LIMIT 10'
    );
    $conversationQuery->execute([$customerId]);
    $conversations = $conversationQuery->fetchAll();
} else {
    $databaseError = 'Data percakapan tidak dapat dimuat. Periksa koneksi database.';
}

page_start('Pesan','customer','Chat','customer-chat-page');
section_heading('CUSTOMER · JASA KITA','Pesan','Lihat percakapan terkait provider dari pesanan Anda.');
?>
<div class="chat-inbox">
    <div class="chat-inbox-heading">
        <div>
            <h2>Percakapan</h2>
            <?php if ($databaseError === ''): ?>
                <p><?= count($conversations) ?> provider dari riwayat pesanan</p>
            <?php endif; ?>
        </div>
        <span class="chat-demo-note">Data demo</span>
    </div>

    <?php if ($databaseError !== ''): ?>
        <div class="notice" role="alert"><?= e($databaseError) ?></div>
    <?php elseif ($conversations === []): ?>
        <div class="service-empty-state">
            <strong>Belum ada percakapan</strong>
            <p>Pesan dengan provider akan tampil setelah Anda melakukan pemesanan.</p>
            <a class="btn btn-primary" href="/public/customer/jelajahi-layanan.php">Cari layanan</a>
        </div>
    <?php else: ?>
        <div class="conversation-list">
            <?php foreach ($conversations as $conversation): ?>
                <?php
                $status = $conversation['status'];
                if ($status === 'waiting_provider') {
                    $preview = 'Saya sudah menerima permintaan. Bisa ceritakan detail pekerjaannya, Kak?';
                } elseif ($status === 'accepted') {
                    $preview = 'Pesanan sudah saya terima. Kita lanjut sesuai jadwal, ya.';
                } elseif ($status === 'cancelled') {
                    $preview = 'Baik, pesanan sudah dibatalkan. Terima kasih sudah memberi kabar.';
                } else {
                    $preview = $previewByService[$conversation['service_title']]
                        ?? 'Terima kasih, Kak. Saya siap membantu kebutuhan layanan Anda.';
                }
                $createdAt = new DateTimeImmutable($conversation['created_at']);
                $timeLabel = $createdAt->format('Y-m-d') === date('Y-m-d')
                    ? $createdAt->format('H:i')
                    : $createdAt->format('d/m');
                ?>
                <article class="conversation-card">
                    <span class="conversation-avatar" aria-hidden="true">
                        <?= e(strtoupper(substr($conversation['provider_name'], 0, 1))) ?>
                    </span>
                    <div class="conversation-content">
                        <div class="conversation-title-row">
                            <div class="conversation-provider">
                                <h3><?= e($conversation['provider_name']) ?></h3>
                                <?php if (str_ends_with($conversation['provider_email'], '@example.test')): ?>
                                    <span class="home-provider-demo" aria-label="Akun contoh">Contoh</span>
                                <?php endif; ?>
                            </div>
                            <time datetime="<?= e($createdAt->format(DateTimeInterface::ATOM)) ?>"><?= e($timeLabel) ?></time>
                        </div>
                        <p class="conversation-service">
                            <?= e($conversation['service_title']) ?>
                            <span>· <?= e($conversation['location'] ?: 'Lokasi belum ditentukan') ?></span>
                        </p>
                        <p class="conversation-preview">Provider: <?= e($preview) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="chat-demo-disclaimer">Pratinjau percakapan ini adalah data contoh; fitur pengiriman pesan belum terhubung.</p>
    <?php endif; ?>
</div>
<?php
page_end();
?>
