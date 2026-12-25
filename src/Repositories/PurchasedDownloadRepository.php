<?php

namespace Webkul\BagistoApi\Repositories;

use Webkul\Sales\Contracts\DownloadableLinkPurchased;
use Webkul\Sales\Repositories\DownloadableLinkPurchasedRepository;

class PurchasedDownloadRepository extends DownloadableLinkPurchasedRepository
{
    /**
     * Identify the API refusal without spending a download.
     */
    public function refusal(DownloadableLinkPurchased $link): ?string
    {
        if (! $this->coreSpendsDownloads()) {
            return $this->refusalFromOrderInvoices($link);
        }

        if ($this->hasUnlimitedDownloads($link)) {
            return null;
        }

        if ($link->download_used >= $this->getInvoicedDownloads($link)) {
            return 'download_limit_exceeded';
        }

        return $this->getRemainingDownloads($link) <= 0 ? 'no_downloads_remaining' : null;
    }

    /**
     * Spend one download, through core where it can; false when core finds none left.
     */
    public function spendDownload(int $id): bool
    {
        if ($this->coreSpendsDownloads()) {
            return $this->consumeDownload($id);
        }

        $this->countDownload($this->find($id));

        return true;
    }

    /**
     * Whether core's repository checks the allowance and spends a download itself.
     */
    protected function coreSpendsDownloads(): bool
    {
        return method_exists(DownloadableLinkPurchasedRepository::class, 'consumeDownload');
    }

    /**
     * The refusal for a core without that check, sharing the order's invoiced quantity across the link.
     */
    protected function refusalFromOrderInvoices(DownloadableLinkPurchased $link): ?string
    {
        $totalInvoiceQty = 0;

        if (isset($link->order->invoices)) {
            foreach ($link->order->invoices as $invoice) {
                $totalInvoiceQty += $invoice->total_qty;
            }
        }

        $totalInvoiceQty *= $link->download_bought / $link->order->total_qty_ordered;

        if ($link->download_used >= $totalInvoiceQty) {
            return 'download_limit_exceeded';
        }

        if (
            $link->download_bought
            && ($link->download_bought - ($link->download_used + $link->download_canceled)) <= 0
        ) {
            return 'no_downloads_remaining';
        }

        return null;
    }

    /**
     * Record one download, expiring the link once none remain, as that core's shop download does.
     */
    protected function countDownload(DownloadableLinkPurchased $link): void
    {
        if (! $link->download_bought) {
            return;
        }

        $remainingDownloads = $link->download_bought - ($link->download_used + $link->download_canceled + 1);

        $this->update([
            'download_used' => $link->download_used + 1,
            'status' => $remainingDownloads <= 0 ? 'expired' : $link->status,
        ], $link->id);
    }
}
