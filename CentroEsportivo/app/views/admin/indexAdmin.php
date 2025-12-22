<?php $this->view("admin/layouts/headerAdmin", $data); ?>

<div class="d-flex">

    <?php $this->view("admin/layouts/sidemenuAdmin", $data); ?>

    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard</h2>
        </div>

        <h3>Registro de Compras</h3>

        <?php if (!empty($data['success_message'])): ?>
            <div class="alert alert-success"><?= $data['success_message'] ?></div>
        <?php elseif (!empty($data['error_message'])): ?>
            <div class="alert alert-danger"><?= $data['error_message'] ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Status</th>
                        <th>Cliente</th> <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['orders'])): ?>
                        <?php foreach ($data['orders'] as $order): ?>
                            <tr>
                                <td><?= $order->getOrderId() ?></td>
                                <td><?= htmlspecialchars($order->getOrderStatus()) ?></td>
                                <td><?= htmlspecialchars($order->getUser()->getUsername()) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($order->getOrderDate())) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Nenhum pedido encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->view("admin/layouts/footerAdmin", $data); ?>