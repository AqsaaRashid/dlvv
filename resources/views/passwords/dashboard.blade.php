<!-- <div class="bg-white">
  <div class="max-w-6xl mx-auto p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      
      <div class="md:col-span-2 bg-[#F3F8FF] rounded-2xl shadow-sm p-6"> -->
        <!-- <h2 class="text-xl font-semibold text-slate-800 mb-4">Recently Used</h2>

        <div class="overflow-hidden rounded-xl bg-white/0">
          <table class="w-full text-left">
            <thead>
              <tr class="text-slate-500 text-sm">
                <th class="py-2 px-2">Title</th>
                <th class="py-2 px-2">Username</th>
                <th class="py-2 px-2">Strength</th>
              </tr>
            </thead>

            <tbody class="text-[15px] text-slate-700">
              @forelse($recentPasswords as $password)
                <tr><td colspan="3"><div class="h-px w-full bg-slate-200/70 my-2"></div></td></tr>

                <tr class="align-middle">
                  
                  <td class="py-3 px-2 font-semibold text-slate-800">
                    {{ $password->title ?? 'N/A' }}
                  </td>

                 
                  <td class="py-3 px-2">
                    {{ $password->username ?? 'N/A' }}
                  </td>

                  
                  <td class="py-3 px-2">
                    @php
                      try {
                          $decrypted = Crypt::decryptString($password->encrypted_password);
                          $isWeak = \App\Http\Controllers\PasswordEntryController::isWeakPassword($decrypted);
                      } catch (\Exception $e) {
                          $isWeak = true;
                      }
                    @endphp

                    @if($isWeak)
                      <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-500 text-white text-sm font-medium">
                        Weak
                      </span>
                    @else
                      <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#84D88A] text-white text-sm font-medium">
                        Strong
                      </span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="py-4 text-center text-slate-500">
                    No recent passwords found.
                  </td>
                </tr>
              @endforelse

              <tr><td colspan="3"><div class="h-px w-full bg-slate-200/70 my-2"></div></td></tr>
            </tbody>
          </table>
        </div>
      </div> -->

      <!-- Right: Cards -->
      <!-- <div class="space-y-6">
         -->
        <!-- 2FA Card -->
        <!-- <div class="bg-[#F3F8FF] rounded-2xl shadow-sm p-6">
          <h3 class="text-[17px] font-semibold text-slate-900 mb-4">
            Two Factor Authentication
          </h3>

          @if (auth()->user()->two_factor_secret)
              <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                    class="inline-flex items-center px-5 py-2 rounded-xl bg-red-500 text-white font-medium hover:opacity-95 transition">
                    Disable
                  </button>
              </form>

              @if (session('status') == 'two-factor-authentication-enabled')
                  <div class="mt-4">
                      <p class="mb-2 text-sm text-gray-600">Scan this QR code in your Authenticator app:</p>
                      {!! auth()->user()->twoFactorQrCodeSvg() !!}
                  </div>

                  <div class="mt-4">
                      <p class="mb-2 text-sm text-gray-600">Recovery Codes (save them safely):</p>
                      @php
                          $codes = decrypt(auth()->user()->two_factor_recovery_codes);
                          if (is_string($codes)) {
                              $codes = json_decode($codes, true);
                          }
                      @endphp
                      <ul class="grid grid-cols-2 gap-2 text-sm text-gray-700">
                          @foreach ($codes as $code)
                              <li class="px-2 py-1 bg-gray-100 rounded">{{ $code }}</li>
                          @endforeach
                      </ul>
                  </div>

                  <div class="mt-6">
                      @if (session('two_factor_confirmed'))
                          <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                              OTP is correct and Two-Factor Authentication is confirmed ✅
                          </div>
                      @endif

                      @if ($errors->any())
                          <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                              <ul class="list-disc list-inside">
                                  @foreach ($errors->all() as $error)
                                      <li>{{ $error }}</li>
                                  @endforeach
                              </ul>
                          </div>
                      @endif

                      <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}">
                          @csrf
                          <label for="code" class="block text-sm text-gray-700 mb-2">Enter OTP from your Authenticator App</label>
                          <input type="text" name="code" id="code"
                                 class="px-3 py-2 border rounded w-full mb-3"
                                 placeholder="123456" required>
                          <button type="submit"
                                  class="px-5 py-2 rounded-xl bg-green-600 text-white font-medium hover:bg-green-700 transition">
                              Confirm 2FA
                          </button>
                      </form>
                  </div>
              @endif

          @else
              <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                  @csrf
                  <button type="submit"
                    class="inline-flex items-center px-5 py-2 rounded-xl bg-[#1976F2] text-white font-medium hover:opacity-95 transition">
                    Enable
                  </button>
              </form>
          @endif
        </div> -->

        <!-- Update Weak Passwords Card -->
        <!-- <div class="bg-[#F6F9FF] rounded-2xl shadow-sm mt-4 p-6 border border-slate-200/40"> -->

    <!-- Header -->
    <!-- <div class="flex items-center gap-3 mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
             class="stroke-[#E7B80A] opacity-90" fill="none" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>

        <h3 class="text-[16px] font-semibold text-slate-900 tracking-tight">
            Security Overview
        </h3>
    </div>


    <!-- CONTENT -->
    <!-- <div class="space-y-6"> -->

        <!-- LAST BACKUP -->
        <!-- <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                     class="stroke-[#E7B80A]" fill="none" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <ellipse cx="12" cy="5" rx="9" ry="3"/>
                    <path d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5"/>
                    <path d="M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"/>
                </svg> -->

                <!-- <span class="text-[14px] text-slate-700">Last Backup</span>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-slate-700 text-[13px]">
                    {{ auth()->user()->last_backup_at ? auth()->user()->last_backup_at->format('M d, h:i A') : 'Never' }}
                </span>

                <a href="{{ route('passwords.backup') }}"
                   class="px-4 py-1.5 rounded-lg bg-blue-600 text-white text-[13px] shadow-sm hover:bg-blue-700 transition">
                    Backup
                </a>
            </div>
        </div> -->


       
    <!-- </div>  -->


    <!-- Divider -->
    <!-- <div class="border-t border-slate-300/40 my-6"></div> -->


    <!-- Weak Passwords -->
    <!-- <div class="flex items-center justify-between">
        <span class="text-[14px] text-slate-700">Weak Passwords Found</span>

        <a href="{{ route('passwords.weak') }}"
           class="px-4 py-1.5 rounded-lg bg-[#1976F2] text-white text-[13px] shadow-sm hover:bg-blue-700 transition">
            Update
        </a>
    </div>

</div> -->

        <!-- password generator -->
