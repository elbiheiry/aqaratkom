<?php

namespace Modules\Auction\Services;

use Exception;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Services\AuctionService;
use Modules\Auth\Entities\User;
use Symfony\Component\HttpFoundation\Response;

class BidService
{
  /**
   * Get all bids on auction.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   */
  public static function getAll(Auction $auction)
  {
    return $auction->bids()->latest()->get();
  }

  /**
   * Get all user bids on auction.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @param  \Modules\Auth\Entities\User  $user
   * @return \Modules\Auction\Entities\Auction
   */
  public static function getUserBids(Auction $auction, User $user, $status = null)
  {
    $query = $user->bids()->where('auction_id', $auction->id);
    $status ? $query->where('status', $status) : null;
    return $query->latest()->get();
  }

  /**
   * Create new bid.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @param  \Modules\Auth\Entities\User  $user
   * @param  array  $bidData
   * @return \Modules\Auction\Entities\Auction
   */
  public static function create(Auction &$auction, User $user, $bidData)
  {
    if (!AuctionService::inProcess($auction)) {
      throw new Exception(__('messages.auction_is_already_closed'), Response::HTTP_BAD_REQUEST);
    }

    if (!self::isValidBid($auction, $bidData)) {
      throw new Exception(__('messages.bid_amount_is_not_valid'), Response::HTTP_BAD_REQUEST);
    }

    $bid = $user->bids()->create($bidData);
    $auction->bids()->save($bid);
    AuctionService::update($auction, ['top_price' => $bidData['amount']]);

    return $bid;
  }

  /**
   * Check if bid data is valid to create a bid on a given auction.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @param  array  $bidData
   * @return boolean
   */
  private static function isValidBid(Auction $auction, $bidData)
  {
    $highestBid = self::highestBid($auction);
    return isset($highestBid) && $bidData['amount'] > $highestBid->amount;
  }

  /**
   * Get highest bid 'amount wise' for a given auction.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @return \Modules\Auction\Entities\Bid 
   */
  public static function highestBid(Auction $auction)
  {
    if (!AuctionService::inProcess($auction)) {
      throw new Exception(__('messages.auction_is_already_closed'), Response::HTTP_BAD_REQUEST);
    }

    return $auction->bids()->max('amount');
  }

  /**
   * Get bids count for a given auction.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @return integer
   */
  public static function bidCount(Auction $auction)
  {
    return $auction->bids()->count();
  }
}
