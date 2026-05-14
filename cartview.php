<?php
session_start();
include_once("includes/config.php");

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$qry = "SELECT c.id AS cart_id, c.quantity, p.productname, p.productprice, p.image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = '$user_id'";
$result = mysqli_query($conn, $qry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Your Cart</title>

<?php include_once("includes/style.php"); ?>
<link rel="stylesheet" href="css/cartview-mobile.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<?php include_once("includes/header.php"); ?>

<section class="bw-page bw-cart-page">
  <div class="container">
    <div class="bw-page-header">
      <h1 class="bw-page-title"><i class="fa-solid fa-cart-shopping"></i> Your Shopping Cart</h1>
      <p class="bw-page-subtitle">Review your items and proceed to secure checkout</p>
    </div>

    <?php if (mysqli_num_rows($result) > 0) { ?>

      <!-- ================= DESKTOP TABLE ================= -->
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="table-dark">
            <tr>
              <th>Image</th>
              <th>Product</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php
            $grand_total = 0;
            while ($row = mysqli_fetch_assoc($result)) {
              $subtotal = $row['productprice'] * $row['quantity'];
              $grand_total += $subtotal;
            ?>
              <tr data-cart-id="<?php echo $row['cart_id']; ?>">
                <td><img src="images/products/<?php echo $row['image']; ?>" width="60" loading="lazy" decoding="async"></td>
                <td><?php echo htmlspecialchars($row['productname']); ?></td>
                <td>₹<?php echo $row['productprice']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo $subtotal; ?></td>
                <td>
                  <a href="removefromcart.php?id=<?php echo $row['cart_id']; ?>" class="text-danger">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

      <!-- ================= MOBILE VIEW ================= -->
      <div class="mobile-cart" id="mobileCartList">
        <?php
        mysqli_data_seek($result, 0);
        $grand_total = 0;
        while ($row = mysqli_fetch_assoc($result)) {
          $subtotal = $row['productprice'] * $row['quantity'];
          $grand_total += $subtotal;
        ?>
          <div class="bw-panel cart-card" data-cart-id="<?php echo $row['cart_id']; ?>" data-remove-url="removefromcart.php?id=<?php echo $row['cart_id']; ?>">
            <div class="cart-swipe-content">
              <div class="cart-row">
                <img src="images/products/<?php echo $row['image']; ?>" class="cart-img" alt="<?php echo htmlspecialchars($row['productname']); ?>" loading="lazy" decoding="async">

                <div class="cart-info">
                  <h6><?php echo htmlspecialchars($row['productname']); ?></h6>
                  <div class="cart-price" data-unit-price="<?php echo (int)$row['productprice']; ?>">₹<?php echo $row['productprice']; ?></div>
                  <div class="qty-feedback" aria-live="polite"></div>
                </div>
              </div>

              <div class="cart-bottom">
                <strong class="item-subtotal">₹<?php echo $subtotal; ?></strong>
                <form action="updatecart.php" method="post" class="qty">
                  <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                  <button type="button" class="qty-btn" data-action="decrease" aria-label="Decrease quantity">−</button>
                  <input type="text" class="qty-value" value="<?php echo $row['quantity']; ?>" readonly>
                  <button type="button" class="qty-btn" data-action="increase" aria-label="Increase quantity">+</button>
                </form>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>

      <!-- ================= CHECKOUT SECTION ================= -->
      <div class="bw-panel checkout-card">
        <div class="checkout-total">
          <span>Subtotal</span>
          <strong id="cartGrandTotal">₹<?php echo $grand_total; ?></strong>
        </div>
        <div class="row g-2">
          <div class="col-6">
            <a href="index.php" class="bw-btn bw-btn-secondary w-100">Continue Shopping</a>
          </div>
          <div class="col-6">
            <a href="checkout.php" class="bw-btn bw-btn-primary w-100">Checkout</a>
          </div>
        </div>
      </div>

      <!-- ================= DESKTOP FOOTER ================= -->
      <div class="desktop-footer mt-4">
        <h4 class="text-end" id="cartDesktopTotal">Total: ₹<?php echo $grand_total; ?></h4>
      </div>

    <?php } else { ?>
      <div class="bw-panel text-center p-5">
        <p class="mb-3">Your cart is currently empty</p>
        <a href="index.php" class="bw-btn bw-btn-primary">Start Shopping</a>
      </div>
    <?php } ?>
  </div>
</section>

<?php include_once("includes/footer.php"); ?>
<?php include_once("includes/script.php"); ?>

<script>
$(document).ready(function() {
  var SWIPE_DELETE_PX = 86;
  var SWIPE_DELETE_THRESHOLD = 54;

  function formatINR(amount) {
    return Number(amount || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 });
  }

  function recalcCartTotals() {
    var total = 0;
    $('.mobile-cart .item-subtotal').each(function() {
      var value = String($(this).text() || '').replace(/[^0-9.]/g, '');
      total += Number(value || 0);
    });

    $('#cartGrandTotal').text('₹' + formatINR(total));
    $('#cartDesktopTotal').text('Total: ₹' + formatINR(total));
  }

  function renderEmptyCartIfNeeded() {
    if ($('.mobile-cart .cart-card').length > 0) {
      return;
    }

    $('.table-responsive').remove();
    $('.mobile-cart').remove();
    $('.checkout-card').remove();
    $('.desktop-footer').remove();

    if (!$('.bw-cart-empty').length) {
      $('.bw-cart-page .container').append(
        '<div class="bw-panel text-center p-5 bw-cart-empty">' +
          '<p class="mb-3">Your cart is currently empty</p>' +
          '<a href="index.php" class="bw-btn bw-btn-primary">Start Shopping</a>' +
        '</div>'
      );
    }
  }

  function closeAllSwipeCards() {
    $('.cart-swipe-content').css('transform', '');
  }

  function deleteCartCard($card) {
    var removeUrl = $card.data('remove-url');
    if (!removeUrl || $card.hasClass('is-removing')) {
      return;
    }

    $card.addClass('is-removing');
    fetch(removeUrl, {
      method: 'GET',
      credentials: 'same-origin',
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).then(function() {
      $card.slideUp(180, function() {
        var cartId = $card.data('cart-id');
        $card.remove();
        if (cartId) {
          $('tr[data-cart-id="' + cartId + '"]').remove();
        }
        recalcCartTotals();
        renderEmptyCartIfNeeded();
      });
    }).catch(function() {
      $card.removeClass('is-removing');
      $card.find('.qty-feedback').text('Unable to remove item');
    });
  }

  var swipeState = {
    card: null,
    content: null,
    startX: 0,
    deltaX: 0,
    dragging: false
  };

  $(document).on('touchstart', '.cart-swipe-content', function(e) {
    if (!e.originalEvent.touches || e.originalEvent.touches.length !== 1) {
      return;
    }
    swipeState.card = $(this).closest('.cart-card').get(0);
    swipeState.content = this;
    swipeState.startX = e.originalEvent.touches[0].clientX;
    swipeState.deltaX = 0;
    swipeState.dragging = true;
    closeAllSwipeCards();
  });

  $(document).on('touchmove', '.cart-swipe-content', function(e) {
    if (!swipeState.dragging || swipeState.content !== this || !e.originalEvent.touches || !e.originalEvent.touches.length) {
      return;
    }

    var currentX = e.originalEvent.touches[0].clientX;
    var dx = currentX - swipeState.startX;
    if (dx > 0) {
      dx = 0;
    }
    if (dx < -SWIPE_DELETE_PX) {
      dx = -SWIPE_DELETE_PX;
    }

    swipeState.deltaX = dx;
    this.style.transform = 'translateX(' + dx + 'px)';
  });

  $(document).on('touchend touchcancel', '.cart-swipe-content', function() {
    if (!swipeState.dragging || swipeState.content !== this) {
      return;
    }

    var $card = $(swipeState.card);
    if (swipeState.deltaX <= -SWIPE_DELETE_THRESHOLD) {
      this.style.transform = 'translateX(-' + SWIPE_DELETE_PX + 'px)';
      deleteCartCard($card);
    } else {
      this.style.transform = '';
    }

    swipeState.dragging = false;
    swipeState.card = null;
    swipeState.content = null;
    swipeState.deltaX = 0;
  });

  $(document).on('click', function(e) {
    if (!$(e.target).closest('.cart-card').length) {
      closeAllSwipeCards();
    }
  });

  $(document).on('click', '.qty-btn', function() {
    var $button = $(this);
    var action = $button.data('action');
    var $form = $button.closest('.qty');
    var $card = $button.closest('.cart-card');
    var $qtyValue = $form.find('.qty-value');
    var $feedback = $card.find('.qty-feedback');
    var cartId = $form.find('input[name="cart_id"]').val();

    if (!cartId || !action || $form.hasClass('is-updating')) {
      return;
    }

    $form.addClass('is-updating');
    $feedback.text('Updating...');

    $.ajax({
      url: 'updatecart.php',
      type: 'POST',
      dataType: 'json',
      data: {
        ajax: 1,
        cart_id: cartId,
        action: action
      },
      success: function(response) {
        if (!response || response.success !== true) {
          $feedback.text('Unable to update');
          return;
        }

        closeAllSwipeCards();

        $qtyValue.val(response.quantity);
        $card.find('.item-subtotal').text('₹' + formatINR(response.item_subtotal));
        $('#cartGrandTotal').text('₹' + formatINR(response.cart_total));
        $('#cartDesktopTotal').text('Total: ₹' + formatINR(response.cart_total));

        $feedback.text('Updated');
        window.setTimeout(function() {
          $feedback.text('');
        }, 900);
      },
      error: function() {
        $feedback.text('Server error');
      },
      complete: function() {
        $form.removeClass('is-updating');
      }
    });
  });
});
</script>

</body>
</html>
