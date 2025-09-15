<!-- Pricing Section -->
<section class="tp-service-pricing pt-50 pb-50" data-background="{{ asset('frontend-assets/img/hero/home-3/hero-bg.png') }}">
    <div class="container">
        <div class="tp-blog-2-section-title-wrapper text-center mb-30">
            <div class="tp-inner-pre">
                <span><i class="fa-solid fa-vest-patches"></i></span>
            </div>
            <h3 class="tp-section__title">Patches Pricing</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Size (inches)</th>
                        <th>20-25 Patches</th>
                        <th>50 Patches</th>
                        <th>100 Patches</th>
                        <th>150 Patches</th>
                        <th>200 Patches</th>
                        <th>300 Patches</th>
                        <th>500 Patches</th>
                        <th>800 Patches</th>
                        <th>1000 Patches</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1 to 5"</td>
                        <td>$110</td>
                        <td>$145</td>
                        <td>$210</td>
                        <td>$300</td>
                        <td>$380</td>
                        <td>$450</td>
                        <td>$700</td>
                        <td>$950</td>
                        <td>$1050</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Options -->
        <div class="service-options">
            <h4>Select Your Options</h4>

            <hr>

            <div>
                <!-- Quantity Selection -->
                <label for="quantity">Choose Quantity:</label>
                <select id="quantity" class="form-control" onchange="updatePrice()">
                    <option value="110">20-25 Patches - $110</option>
                    <option value="145">50 Patches - $145</option>
                    <option value="210">100 Patches - $210</option>
                    <option value="300">150 Patches - $300</option>
                    <option value="380">200 Patches - $380</option>
                    <option value="450">300 Patches - $450</option>
                    <option value="700">500 Patches - $700</option>
                    <option value="950">800 Patches - $950</option>
                    <option value="1050">1000 Patches - $1050</option>
                </select>
            </div>


            <div class="row">
                <div class="col-6">
                    <!-- Backing Options -->
                    <label class="mt-3">Choose Backing:</label>
                    <div>
                        <input type="radio" name="backing" value="0" checked onchange="updatePrice()"> Iron On (Free)
                    </div>
                    <div>
                        <input type="radio" name="backing" value="0.35" onchange="updatePrice()"> Velcro (+$0.35 per patch)
                    </div>
                    <div>
                        <input type="radio" name="backing" value="0.35" onchange="updatePrice()"> Peel n Stick (+$0.35 per patch)
                    </div>
                </div>

                <div class="col-6">
                    <!-- Additional Fees -->
                    <label class="mt-3">Extras:</label>
                    <div>
                        <input type="checkbox" id="pvcMould" value="40" onchange="updatePrice()"> PVC Mould (+$40)
                    </div>
                    <div>
                        <input type="checkbox" id="leatherStamp" value="40" onchange="updatePrice()"> Leather Stamp (+$40)
                    </div>
                </div>
            </div>

            <hr>

            <!-- Total Price -->
            <h4 class="text-center">Total Price: <span id="totalPrice">$110</span></h4>
            
            <hr>

            <!-- Order Button -->
            <div class="tp-hero-2-btn d-flex flex-wrap align-items-center justify-content-center gap-3">
                <a class="tp-btn py-1" href="tel:+17059901880">
                  <i class="fa fa-phone"></i>+1 705 990 1880
                  <i class="fa-regular fa-arrow-right-long ml-10"></i>
                </a>
                
                <a id="whatsappBtn"
                   class="tp-btn bg-success text-white py-1"
                   href="https://wa.me/17059901880?text=Hi%20I%20would%20like%20to%20place%20an%20order"
                   target="_blank">
                   Order on WhatsApp <i class="fa-regular fa-arrow-right-long"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    function updatePrice() {
        let basePrice = parseFloat(document.getElementById("quantity").value);
        let backingPrice = parseFloat(document.querySelector('input[name="backing"]:checked').value);
        let extraPVC = document.getElementById("pvcMould").checked ? 40 : 0;
        let extraLeather = document.getElementById("leatherStamp").checked ? 40 : 0;

        let total = basePrice + (backingPrice * parseFloat(document.getElementById("quantity").selectedOptions[0].text.split(" ")[0])) + extraPVC + extraLeather;

        document.getElementById("totalPrice").innerText = "$" + total;

        // Update WhatsApp Link
        let message = `Hello, I want to order patches.\nQuantity: ${document.getElementById("quantity").selectedOptions[0].text}.\nBacking: ${document.querySelector('input[name="backing"]:checked').parentElement.innerText.trim()}.\nExtras: ${extraPVC ? 'PVC Mould, ' : ''}${extraLeather ? 'Leather Stamp, ' : ''}.\nTotal Price: $${total}`;
        document.getElementById("whatsappBtn").href = `https://wa.me/03102323245?text=${encodeURIComponent(message)}`;
    }
</script>