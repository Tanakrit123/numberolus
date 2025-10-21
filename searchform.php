<style>
    .search-box-num {
        border: 2px solid #ddd;
        border-radius: 4px;
        padding: 8px 12px;
        margin: 5px;
        width: 40px;
        height: 40px;
        text-align: center;
        transition: border-color 0.3s;
    }

    .search-box-num::placeholder {
        color: #999;
    }

    .search-box-num:focus {
        outline: none;
        border-color: #007bff;
    }

    .btn-gradient-border {
        color: rgb(var(--text-color));
        border: 2px double transparent;
        background-image: linear-gradient(rgb(13, 14, 33), rgb(13, 14, 33)),
            radial-gradient(circle at left top, rgb(1, 110, 218), rgb(217, 0, 192));
        background-origin: border-box;
        background-clip: padding-box, border-box;
    }

    .text-glow {
        text-shadow: 0 0 80px rgb(192 219 255 / 75%), 0 0 32px rgb(65 120 255 / 24%);
    }

    .text-gradient {
        background: linear-gradient(to right, #30CFD0, #c43ad6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .container1 {
        display: flex;
        justify-content: space-between;
        background-color: #a47f00;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
        margin-left: 2%;
        margin-right: 2%;
        background-image: url(BG.png);
        background-size: cover;
        background-position: center;
    }

    .button-num {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }

    .num-button {
        width: 40px;
        height: 40px;
        margin: 5px;
    }

    .dislike-num {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }

    .dislike-button {
        width: 40px;
        height: 40px;
        margin: 5px;
    }
</style>
<?php $typesOptionsQuery = "SELECT * FROM types WHERE id BETWEEN 6 AND 27";
$typesOptionsResult = mysqli_query($conn, $typesOptionsQuery);
$typesOptions = mysqli_fetch_all($typesOptionsResult, MYSQLI_ASSOC); ?>
<div class="container1 mb-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12 bg-transparent p-2 rounded shadow-lg">
                <div class="container w-75 mt-2 ">
                    <div class="row">
                        <div class="text-center">
                            <div id="warningMessage" style=" border-radius: 10px; background-color: pink; color: red;">
                            </div>
                            <div class="input-group ">
                                <input type="text" class="form-control shadow" name="number" id="phoneNumberInput"
                                    placeholder="กรอกเบอร์" oninput="limitToTenDigits(this)">
                                <div class="input-group-append">
                                    <button class="btn btn-gradient-border btn-glow shadow"
                                        onclick="analyzePhoneNumber()">วิเคราะห์เบอร์</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <form action="search.php" method="POST" class="form-inline">
                        <div class="row">
                            <div class="seacrhnumber text-center mt-4 ">
                                <input type="number" data-position="0" name="positions[]" class="search-box-num shadow"
                                    value="0" readonly="readonly">
                                <input type="tel" data-position="1" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <input type="tel" data-position="2" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <span>-</span>
                                <input type="tel" data-position="3" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <input type="tel" data-position="4" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <input type="tel" data-position="5" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <span>-</span>
                                <input type="tel" data-position="6" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <input type="tel" data-position="7" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <input type="tel" data-position="8" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                                <input type="tel" data-position="9" name="positions[]" class="search-box-num shadow"
                                    maxlength="1" placeholder="-" value>
                            </div>
                            <div class="col-lg-6 col-md-8  mt-4">
                                <div class="range-price">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-6 d-flex align-items-center">
                                                <label for="price_low"
                                                    class="form-label mr-2 text-dark">ช่วงราคา</label>
                                                <input type="tel" class="form-control low txt_price_low shadow"
                                                    id="price_low" name="price_low" placeholder="999" maxlength="7">
                                                <span class="mx-2">-</span>
                                                <input type="tel" class="form-control high txt_price_high shadow"
                                                    name="price_high" placeholder="999,999" maxlength="7">
                                                <label class="form-label ml-2 text-dark">บาท</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class=" col-lg-6 col-md-4  mt-4  text-center">
                                <select class="custom-select w-auto shadow" id="Provider" name="Provider">
                                    <option value="">เลือกเครือข่าย</option>
                                    <?php foreach ($providerOptions as $providerOption): ?>
                                        <option value="<?php echo $providerOption['option_value']; ?>">
                                            <?php echo $providerOption['option_value']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="container mt-3">
                                <div class="row">
                                    <div class="col-md-12 col-lg-6 text-center">
                                        <div class="button-num mb-3 mt-2 d-flex justify-content-center ">
                                            <?php for ($i = 0; $i <= 9; $i++): ?>
                                                <button class="btn btn-primary text-light num-button m-1 shadow "
                                                    data-favnum="<?php echo $i; ?>">
                                                    <?php echo $i; ?>
                                                </button>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="favorite-num d-flex justify-content-center">
                                            <div class="favorite bg-light p-3 rounded text-dark  shadow">
                                                <label>ตัวเลขที่ชอบ</label>
                                                <div id="selected-fav-numbers" class="mt-2"></div>
                                                <input type="hidden" id="selected-fav-numbers-input"
                                                    name="selected_numbers">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-6 text-center">
                                        <div class="dislike-num mb-3 mt-2 d-flex justify-content-center ">
                                            <?php for ($i = 0; $i <= 9; $i++): ?>
                                                <button class="btn btn-danger text-light dislike-button m-1 shadow "
                                                    data-dislikednum="<?php echo $i; ?>">
                                                    <?php echo $i; ?>
                                                </button>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="dislike-num d-flex justify-content-center ">
                                            <div class="dislike bg-light p-3 rounded text-dark shadow">
                                                <label>เลขที่ไม่ชอบ</label>
                                                <div id="disliked-numbers" class="mt-2"></div>
                                                <input type="hidden" id="disliked-numbers-input"
                                                    name="disliked_numbers">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3 mb-3 d-flex justify-content-center ">
                                <div class="shadow text-center">
                                    <div class="search-some bg-light p-3 rounded text-dark">
                                        <label for="Set_of_numbers">ค้นหาชุดเลขที่ชอบ</label>
                                        <input type="tel" maxlength="10" class="form-control mt-2"
                                            placeholder="ชุดเลขที่ชอบ 24,56" id="Set_of_numbers" name="Set_of_numbers">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center ">
                                <button id="searchButton"
                                    class="btn-gradient-border btn-glow ml-2 w-25 rounded btn">ค้นหา</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="divider"></div>

<script>
    function limitToTenDigits(input) {
        input.value = input.value.replace(/\D/g, '');
        if (input.value.length > 10) {
            input.value = input.value.slice(0, 10);
        }
    }

    function analyzePhoneNumber() {
        var phoneNumber = document.getElementById('phoneNumberInput').value;
        if (phoneNumber === "") {
            document.getElementById('warningMessage').textContent = 'Please enter a phone number.';
            return;
        } else if (phoneNumber.length !== 10) {
            document.getElementById('warningMessage').textContent = 'Please enter 10 numeric digits.';
            return;
        } else {
            document.getElementById('warningMessage').textContent = '';
        }
        var analyzeURL = 'analyze.php?phone_number=' + encodeURIComponent(phoneNumber);
        window.open(analyzeURL, '_blank');
    }
    $(document).ready(function () {
        var selectedNumbers = [];
        var dislikedNumbers = [];
        function updateButton(button, selectedArray, inputField) {
            var num = $(button).data(selectedArray === dislikedNumbers ? 'dislikednum' : 'favnum').toString();
            var index = selectedArray.indexOf(num);
            if (
                (selectedArray === dislikedNumbers && selectedNumbers.includes(num)) ||
                (selectedArray === selectedNumbers && dislikedNumbers.includes(num))
            ) {
                return;
            }
            if (index === -1) {
                selectedArray.push(num);
                $(button).addClass('selected');
            } else {
                selectedArray.splice(index, 1);
                $(button).removeClass('selected');
            }
            $(inputField).text(selectedArray.join(', '));
            $(inputField + '-input').val(selectedArray.join(','));
        }
        $('.num-button').click(function (event) { /*1*/
            event.preventDefault();
            updateButton(this, selectedNumbers, '#selected-fav-numbers');
        });

        $('.dislike-button').click(function (event) {
            event.preventDefault();
            updateButton(this, dislikedNumbers, '#disliked-numbers');
        });
        $('#searchButton').click(function () {
            $('#selected-fav-numbers-input').val(selectedNumbers.join(','));
            $('#disliked-numbers-input').val(dislikedNumbers.join(','));
            $('form').submit();
        });
    });
</script>