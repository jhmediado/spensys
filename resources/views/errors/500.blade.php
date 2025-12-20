@extends('errors::minimal')

@section('title', __('Server Error'))
@section('code', '500')
@section('message', __('The server encountered an unexpected error. Please try again later or contact support.'))
