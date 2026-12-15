<form class="area-check" action="{{ route('service-areas.check') }}" method="post" data-area-check data-pending="Checking your service area…">
                @csrf
                <label for="home-pin">{{ site_copy('contact', 'check_service_in_your_area') }}</label>
                <div class="area-check__controls">
                    <input id="home-pin" name="pin" inputmode="numeric" autocomplete="postal-code" maxlength="6" pattern="[1-9][0-9]{5}" placeholder="{{ site_copy('contact', 'enter_six_digit_pin') }}" required>
                    <button class="btn" type="submit" data-checking-label="{{ site_copy('contact', 'checking_availability') }}">{{ site_copy('contact', 'check_availability') }}</button>
                </div>
                <p class="area-check__result" data-area-result role="status" aria-live="polite" data-state="{{ session('area_check_status', $errors->has('pin') ? 'error' : '') }}">{{ session('area_check_message', $errors->first('pin')) }}</p>
            </form>
