@extends('admin.layouts.mainLayout.masterlayout')

@push('style')
        <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush
@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
            <div id="about-section" >
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">About Section Management</h2>
                </div>
                
                <div class="card section-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-info-circle"></i> About Content</span>
                            {{-- <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                <i class="bi bi-pencil"></i> Edit All
                            </button> --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" id="aboutContainer">
                            
                        </div>
                    </div>
                </div>
            </div>

            {{-- UPDATE MODAL --}}
            <div class="modal fade" id="editAboutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="updateLabel">Edit</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form id="updateForm">
                        <div class="modal-body">          
                                <div class="modal-body">
                                    <input type="text" id="colName" class="form-control" value="">
                                    <input type="file" id="fileInput" class="form-control d-none">
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" value="Save changes" class="btn btn-primary">
                        </div>
                    </form>
                    </div>
                </div>
            </div>
            

            

<!-- About Section -->
            

@endsection

@push('script')
<script src="{{ asset('admin/js/admin.js') }}"></script>
<script>
        function loadData() {
            fetch('/admin/api/about')
            .then(response => response.json())
            .then(data => {
                var aboutData = data.about ?? {};
                // console.log(data.about));
                const aboutContainer = document.querySelector('#aboutContainer');

                var tabledata =  `<table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;">Field</th>
                                        <th>Content</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>`;
                    tabledata+=`<tbody>
                                    <tr>
                                        <td><strong>img1</strong></td>
                                        <td> <img src="/uploads/${aboutData.img1}" class="img-thumbnail img-fluid mb-4" alt="" width="300"> </td>
                                        <td>
                                            <button type="button"  href="/" class="btn btn-sm btn-warning btn-action" data-bs-aboutcol="img1" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>description</strong></td>
                                        <td> ${aboutData.description ?? 'About Yummy Restaurant' }</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning btn-action" data-bs-aboutcol="description" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>features</strong></td>
                                        <td> ${aboutData.features ?? 'Maintains hygiene' }</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning btn-action" data-bs-aboutcol="features" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>subDescription</strong></td>
                                        <td> ${aboutData.subDescription ?? 'We serve the finest cuisine with passion and dedication...'}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning btn-action" data-bs-aboutcol="subDescription" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>bookContact</strong></td>
                                        <td>${aboutData.bookContact ?? '+1 234 567 890'}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning btn-action" data-bs-aboutcol="bookContact" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>video</strong></td>
                                        <td>${aboutData.video ? 
                                            `<video width="300" controls>
                                                <source src="/uploads/${aboutData.video}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>` 
                                            : 'No video uploaded'}
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning btn-action" data-bs-aboutcol="video" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>`
                    tabledata += `</table>`;
                    aboutContainer.innerHTML = tabledata;

                });
                
            }
        
            
        loadData();

        let selectedCol = null;


        //open update post modal
        const editModal = document.querySelector('#editAboutModal')
        if (editModal) {
            editModal.addEventListener('show.bs.modal', event => {
                // Button that triggered the modal
                const button = event.relatedTarget
                // Extract info from data-bs-* attributes
                selectedCol = button.getAttribute('data-bs-aboutcol')
                console.log(selectedCol);
    
                fetch('/admin/api/about')
                .then(response => response.json())
                .then(data => {
                    var aboutData =   data.about ?? {};
                    // const colData =   aboutData[selectedCol];
                    // document.querySelector('#colName').value =colData;

                    document.querySelector('#colName').classList.add('d-none');
                    document.querySelector('#fileInput').classList.add('d-none');

                    if(selectedCol === 'img1' || selectedCol === 'video') {
                        document.querySelector('#fileInput').classList.remove('d-none');
                    } else {
                        document.querySelector('#colName').classList.remove('d-none');
                        document.querySelector('#colName').value = aboutData[selectedCol] ?? '';
                    }
                
                });

            });

        //UPDATE ABOUT DETAILS
            var updateForm = document.querySelector('#updateForm');

            updateForm.onsubmit = async (e) => {
                e.preventDefault();

                // const value = document.querySelector('#colName').value;

                let formData = new FormData();
                // formData.append(selectedCol, value);
                formData.append('_method', 'PUT');
                formData.append('_token', document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                );
                
                if (selectedCol === 'img1' || selectedCol === 'video') {
                    const file =  document.querySelector('#fileInput').files[0];
                    if(file) formData.append(selectedCol, file);
                } else {
                    formData.append(selectedCol,document.querySelector('#colName').value);
                }

                // if(doucment)
                // let response = await fetch('/admin/about/1', {
                //     method: 'POST',
                //     headers: {
                //         'X-CSRF-TOKEN': document
                //             .querySelector('meta[name="csrf-token"]')
                //             .getAttribute('content')
                //     },
                //     body: formData
                // })

                const response = await fetch('/admin/api/about/1', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (!response.ok) {
                        const err = await response.text();
                        console.error(err);
                        return;
                    }
                
                const result = await response.json();

                if (result.success) {
                    bootstrap.Modal.getInstance(editModal).hide();
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    loadData(); // refresh table
                }
            };
        }
            
    </script>
@endpush
    
    
             {{-- <table class="table table-hover mb-0">
            //                     <thead>
            //                         <tr>
            //                             <th style="width: 20%;">Field</th>
            //                             <th>Content</th>
            //                             <th style="width: 15%;">Actions</th>
            //                         </tr>
            //                     </thead>
            //                     <tbody>
            //                         <tr>
            //                             <td><strong>img1</strong></td>
            //                             <td>{{ $aboutData->img1 ?? 'info@yummy.com' }}</td>
            //                             <td>
            //                                 <button class="btn btn-sm btn-primary btn-action">
            //                                     <i class="bi bi-pencil"></i> Edit
            //                                 </button>
            //                             </td>
            //                         </tr>
            //                         <tr>
            //                             <td><strong>description</strong></td>
            //                             <td>{{ $aboutData->description ?? 'About Yummy Restaurant' }}</td>
            //                             <td>
            //                                 <button class="btn btn-sm btn-primary btn-action">
            //                                     <i class="bi bi-pencil"></i> Edit
            //                                 </button>
            //                             </td>
            //                         </tr>
            //                         <tr>
            //                             <td><strong>subDescription</strong></td>
            //                             <td>{{ Str::limit($aboutData->subDescription ?? 'We serve the finest cuisine with passion and dedication...', 100) }}</td>
            //                             <td>
            //                                 <button class="btn btn-sm btn-primary btn-action">
            //                                     <i class="bi bi-pencil"></i> Edit
            //                                 </button>
            //                             </td>
            //                         </tr>
            //                         <tr>
            //                             <td><strong>bookContact</strong></td>
            //                             <td>{{ $aboutData->bookContact ?? '+1 234 567 890' }}</td>
            //                             <td>
            //                                 <a href="/" class="btn btn-sm btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#editAboutModal">
            //                                     <i class="bi bi-pencil"></i> Edit
            //                                 </a>
            //                             </td>
            //                         </tr>
            //                         <tr>
            //                             <td><strong>video</strong></td>
            //                             <td>{{ $aboutData->video ?? 'info@yummy.com' }}</td>
            //                             <td>
            //                                 <button class="btn btn-sm btn-primary btn-action">
            //                                     <i class="bi bi-pencil"></i> Edit
            //                                 </button>
            //                             </td>
            //                         </tr>
            //                     </tbody>
            //                 </table> --}}