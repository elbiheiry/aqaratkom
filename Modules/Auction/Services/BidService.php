<?php

namespace Modules\Auction\Services;

use Exception;
use Modules\Auction\Entities\Auction;
use Modules\Auction\Entities\Bid;
use Modules\Auction\Entities\BidRequest;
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
  public static function getUserBidRequests(User $user, $status)
  {
    return BidRequest::where([['user_id', $user->id], ['status' => $status]])->paginate();
  }

  /**
   * Create new bid.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @param  \Modules\Auth\Entities\User  $user
   * @param  array  $bidData
   * @return \Modules\Auction\Entities\Auction
   */
  public static function newBid(Auction &$auction, User $user, $bidData)
  {
    self::checkIfCanBid($auction, $user);

    if (!self::isValidBid($auction, $bidData)) {
      throw new Exception(__('messages.bid_amount_is_not_valid'), Response::HTTP_BAD_REQUEST);
    }

    $bid = Bid::updateOrCreate(
      [
        'user_id' => auth()->id(),
        'auction_id' => $auction->id
      ],
      [...$bidData]
    );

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
    if ($highestBid = self::highestBid($auction)) {

      return isset($highestBid) && $bidData['amount'] > $highestBid;
    } else {
      return $bidData['amount'] > $auction->top_price;
    }
  }

  /**
   * Get highest bid 'amount wise' for a given auction.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @return \Modules\Auction\Entities\Bid 
   */
  public static function highestBid(Auction $auction)
  {
    AuctionService::checkIfClosed($auction);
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

  /**
   * Create new bid request.
   *
   * @param  \Modules\Auction\Entities\Auction  $auction
   * @param  \Modules\Auth\Entities\User  $user
   * @return \Modules\Auction\Entities\BidRequest
   */
  public static function createBidRequest(Auction $auction, User $user, $bidRequestData)
  {
    AuctionService::checkIfClosed($auction);
    if (BidRequest::where([['user_id', $user->id], ['auction_id', $auction->id]])->exists())
      throw new Exception(__('messages.request_is_already_submitted'), Response::HTTP_BAD_REQUEST);

    BidRequest::create([
      'user_id' =>
      $user->id, 'auction_id' =>
      $auction->id,
      ...$bidRequestData
    ]);

    $bid = Bid::create([
      'amount' => $bidRequestData['amount'],
      'user_id' => $user->id,
      'auction_id' => $auction->id
    ]);

    return $bid;
  }

  public static function canBid(Auction $auction, User $user)
  {
    return BidRequest::where([
      ['user_id', $user->id],
      ['auction_id', $auction->id],
      ['status', 'approved']
    ])->exists();
  }

  public static function checkIfCanBid(Auction $auction, User $user)
  {
    AuctionService::checkIfClosed($auction);
    if (!self::canBid($auction, $user)) {
      throw new Exception(__('messages.request_is_not_approved_yet'), Response::HTTP_BAD_REQUEST);
    }
  }
}
