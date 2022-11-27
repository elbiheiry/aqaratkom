<?php

namespace Modules\Auction\Services;

use Exception;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Enums\BidRequestStatusEnum;
use Modules\Estate\Entities\Estate;
use Symfony\Component\HttpFoundation\Response;

class AuctionService
{
  /**
   * Get all auctions.
   *
   * @return Illuminate\Database\Eloquent\Collection
   */
  public static function getAll($closed = null)
  {
    return $closed ?
      Auction::closed()->orderBy('created_at', 'DESC')->paginate()
      : Auction::orderBy('created_at', 'DESC')->paginate();
  }


  /**
   * Create new auction.
   *
   * @param  \Modules\Estate\Entities\Estate  $estate
   * @param  Array  $auctionData
   * @return \Modules\Auction\Entities\Auction
   */
  public static function create(Estate $estate, $auctionData)
  {
    return $estate->auction()->create($auctionData);
  }

  /**
   * Update auction.
   *
   * @param \Modules\Auction\Entities\Auction auction
   * @param  Array  $auctionData
   * @return \Modules\Auction\Entities\Auction
   */
  public static function update(Auction &$auction, $auctionData)
  {
    return $auction->update($auctionData);
  }

  /**
   * Delete auction.
   *
   * @param \Modules\Auction\Entities\Auction $auction
   */
  public static function delete(Auction $auction)
  {
    return $auction->delete();
  }

  /**
   * Terminate auction.
   *
   * @param \Modules\Auction\Entities\Auction $auction
   * @return \Modules\Auction\Entities\Auction $auction
   */
  public static function terminate(Auction &$auction)
  {
    self::checkIfClosed($auction);
    self::update($auction, ['is_closed' => 1, 'end_at' => now()]);
    $auction->bidRequests()->update(['status' => BidRequestStatusEnum::CLOSED]);
    return true;
  }

  /**
   * Determines if auction is in process.
   *
   * @param \Modules\Auction\Entities\Auction $auction
   * @return Boolean
   */
  public static function inProcess(Auction $auction)
  {
    return !($auction->is_closed || now()->isAfter($auction->end_at));
  }

  public static function checkIfClosed(Auction $auction)
  {
    if (!self::inProcess($auction))
      throw new Exception(__('messages.auction_is_already_closed'), Response::HTTP_BAD_REQUEST);
  }
}
