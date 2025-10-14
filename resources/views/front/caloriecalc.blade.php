@extends('layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="row justify-content-center">
                <!-- <div class=" col-12 d-lg-none  d-md-none d-block caloreFirstImg">
                    <img src="https://ananda.in/assets2/img/mobile-chat.png" alt="" class="img-fluid">
                </div> -->
                <div class="col-lg-12 col-12 position-relative cahtbot">
                    <img src="{{ asset('storage/people/pers.png') }}" alt="" class="img-fluid person">
                    <div class="wrapper calculatorDiv">
                        <div class="wrapper">
                            <div class="title"><h3>Calorie Calculator</h3></div>
                            <div class="box new-box">
                                                            
                                <form method="post" class="calorie-form side-box">
                                    <div class="calorie-form-row">
                                        <label for="age">Age:</label>
                                        <div class="calInputFeald">
                                        <img src="{{ asset('storage/others/age.png') }}" alt="" class="calImgIcon">
                                        <input type="number" id="age" placeholder="Enter your age" name="age" value="" required min="0" max="120" step="1" oninput="if(this.value.length > 3) this.value = this.value.slice(0, 3); this.setCustomValidity(this.validity.rangeOverflow ? 'Age must be 120 or less.' : this.validity.rangeUnderflow ? 'Age must be 0 or more.' : '');">
                                        </div>
                                    </div>

                                    <div class="calorie-form-row">
                                        <label for="gender">Gender:</label>
                                        <div class="calInputFeald">
                                        <img src="{{ asset('storage/others/gender.png') }}" alt="" class="calImgIcon">
                                        <select id="gender" name="gender" required>
                                            <option  selected>Select Gender</option>

                                            <option value="male" >Male</option>
                                            <option value="female" >Female</option>
                                        </select>
                                        </div>
                                    </div>

                                    <div class="calorie-form-row">
                                        <label for="height">Height (cm):</label>
                                        <div class="calInputFeald">
                                        <img src="{{ asset('storage/others/height1.png') }}" alt="" class="calImgIcon">
                                        <input type="number" placeholder="Enter your Height (cm)" id="height" name="height" value="" required>
                                    </div>
                                    </div>

                                    <div class="calorie-form-row">
                                        <label for="weight">Weight (kg):</label>
                                        <div class="calInputFeald">
                                        <img src="{{ asset('storage/others/weight.png') }}" alt="" class="calImgIcon">
                                        <input type="number" id="weight" placeholder="Enter your Weight (kg)" name="weight" value="" required>
                                        </div>
                                    </div>

                                    <div class="calorie-form-row">
                                        <label for="activity">Activity Level:</label>
                                        <div class="calInputFeald">
                                        <img src="{{ asset('storage/others/stretching-exercises.png') }}" alt="" class="calImgIcon">
                                        <select id="activity" name="activity" required>
                                            <option selected >Select Activity Level</option>
                                            <option value="sedentary" >Sedentary: little or no exercise</option>
                                            <option value="light" >Light: exercise 1-3 times/week</option>
                                            <option value="moderate" >Moderate: exercise 4-5 times/week</option>
                                            <option value="active" >Active: daily exercise or intense exercise 3-4 times/week</option>
                                            <option value="very_active" >Very Active: intense exercise 6-7 times/week</option>
                                            <option value="extra_active" >Extra Active: very intense exercise daily, or physical job</option>
                                        </select>
                                        </div>
                                    </div>

                                    <button type="submit">Calculate</button>
                                </form>

                                
                            </div>
                        </div>
                    </div>
                    <!-- <img src="https://ananda.in/assets2/img/rbt.png" alt="" class="img-fluid robot float opacityClass"> -->
                    <div class="weightImg">
                    <img src="{{ asset('storage/others/weightMachine.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>

<script>
document.getElementById('calorie-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value);
    const age = parseInt(document.getElementById('age').value);
    const gender = document.getElementById('gender').value;
    
    let bmr;

    if(gender === 'male') {
        bmr = 10 * weight + 6.25 * height - 5 * age + 5;
    } else {
        bmr = 10 * weight + 6.25 * height - 5 * age - 161;
    }

    document.getElementById('result').innerHTML = `<h3>Estimated Calories: ${bmr.toFixed(0)} kcal/day</h3>`;
});
</script>
@endsection
