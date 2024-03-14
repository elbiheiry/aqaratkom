<?php

namespace App\Jobs;

use App\Services\TakamolatService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Modules\Ad\Entities\Ad;
use Modules\Ad\Services\AdDetailsService;

class ConvertLicensedAdsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(private Ad $ad)
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //         is_converted
        // is_failed
        // failed_reason
        if (is_null($this->ad->nationality_id)) {

            $this->ad->update([
                'is_failed' => true,
                'failed_reason' => 'no nationality id'
            ]);
            return;
        }
        if ($this->ad->license_number == null) {
            $this->ad->update([
                'is_failed' => true,
                'failed_reason' => 'no license number'
            ]);
            return;
        }
        $result = null;
        $nationalityType = null;
        if ($this->ad->nationality_type == null) {

            $result = TakamolatService::createRequest(
                $this->ad->license_number,
                $this->ad->nationality_number,
                1
            );
            $nationalityType = 'marketer';
            if ($result['success'] == false) {
                $result = TakamolatService::createRequest(
                    $this->ad->license_number,
                    $this->ad->nationality_number,
                    2
                );
                $nationalityType = 'company';
                if ($result['success'] == false) {
                    $this->ad->update([
                        'is_failed' => true,
                        'failed_reason' => $result['message'] . ' need nationality type and data is failed'
                    ]);
                    return;
                }
            }
            try {
                DB::beginTransaction();
                $adDetailsService = new AdDetailsService();
                $adDetailsService->updateEstateDetails($result['body'], $this->ad->estate_id);
                $adDetailsService->updateAdDetails($result['body'], $this->ad);
                $this->ad->update([
                    'nationality_type' => $nationalityType
                ]);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                $this->ad->update([
                    'is_failed' => true,
                    'failed_reason' => $e->getMessage()
                ]);
                return;
            }
        }
    }
}
